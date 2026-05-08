<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use TomatoPHP\FilamentEcommerce\Models\Order;
use AeenDigital\DigitalServices\Ecommerce\OrderFulfiller;
use Illuminate\Support\Facades\Log;

class FulfillDigitalOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(public Order $order)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(OrderFulfiller $fulfiller): void
    {
        Log::info("FulfillDigitalOrder started for Order #{$this->order->id}");

        // Reload fresh from DB to avoid stale state from the observer
        $this->order = $this->order->fresh(['ordersItems.product', 'user', 'account']);

        // Only fulfill if paid and not already completed
        // NOTE: 'failed' is intentionally allowed so manual retries and queue retries work correctly
        if (!$this->order->is_payed || $this->order->status === 'completed') {
            Log::info("Order #{$this->order->id} is not eligible for fulfillment. (Paid: {$this->order->is_payed}, Status: {$this->order->status})");
            return;
        }

        $allSuccess = true;

        foreach ($this->order->ordersItems as $item) {
            $product = $item->product;

            if (!$product || $product->type !== 'digital') {
                continue; // Skip non-digital items
            }

            // Pull product meta — this contains domain and available_providers from catalog sync
            $meta = is_array($product->meta) ? $product->meta : [];

            // Try to read meta from productMetas if the flat array is empty
            if (empty($meta)) {
                $metaDomain = $product->productMetas()->where('key', 'domain')->first();
                $metaProviders = $product->productMetas()->where('key', 'available_providers')->first();
                if ($metaDomain) $meta['domain'] = $metaDomain->value;
                if ($metaProviders) $meta['available_providers'] = $metaProviders->value;
            }

            $domain = $meta['domain'] ?? 'giftcards';

            // BUG FIX: Read the per-item recipient stored at checkout time
            // This allows airtime to go to the buyer's phone but a gift card to go to a different email
            $storedRecipient = $this->order->orderMetas()
                ->where('key', "recipient_for_product_{$product->id}")
                ->first()?->value;

            // Fallback chain: stored recipient → order phone (airtime/utility) → user email
            $recipient = $storedRecipient
                ?? (($domain === 'airtime' || $domain === 'utility')
                    ? $this->order->phone
                    : ($this->order->user?->email ?? $this->order->account?->email ?? $this->order->phone));

            $payload = [
                'domain'       => $domain,
                'recipient'    => $recipient,
                'amount'       => $item->price, // Unit price, not total
                'product_meta' => $meta,
                'reference'    => "ORDER-{$this->order->id}-ITEM-{$item->id}",
            ];

            try {
                // Fulfill once per unit quantity
                for ($i = 0; $i < $item->qty; $i++) {
                    $payload['reference'] = "ORDER-{$this->order->id}-ITEM-{$item->id}-{$i}";

                    $transaction = $fulfiller->fulfil($payload);

                    // BUG FIX: Only access fields that actually exist on TransactionData DTO:
                    // transactionId, status, reference, cardNumber, pinCode, qrCodeUrl, message, rawResponse
                    $artifact = [
                        'transaction_id' => $transaction->transactionId,
                        'status'         => $transaction->status,
                        'reference'      => $transaction->reference,
                        'pin_code'       => $transaction->pinCode,
                        'card_number'    => $transaction->cardNumber,
                        'qr_code_url'    => $transaction->qrCodeUrl,
                        'message'        => $transaction->message,
                        'domain'         => $domain,
                        'recipient'      => $recipient,
                        'product_name'   => $product->name,
                        'fulfilled_at'   => now()->toISOString(),
                    ];

                    // Store the artifact in order meta — keyed by item ID and unit index
                    $this->order->meta(
                        "fulfillment_artifact_{$item->id}_{$i}",
                        json_encode($artifact)
                    );

                    Log::info("FulfillDigitalOrder: item {$item->id} unit {$i} fulfilled.", [
                        'order_id'       => $this->order->id,
                        'transaction_id' => $transaction->transactionId,
                        'domain'         => $domain,
                    ]);
                }

            } catch (\Throwable $e) {
                if ($domain === 'aeen_giftcard') {
                    try {
                        $giftCardService = app(\App\Services\GiftCardService::class);
                        $giftCard = $giftCardService->create(
                            name: 'Aeen Gift Card - $' . number_format($item->price, 2),
                            balance: $item->price
                        );

                        $artifact = [
                            'transaction_id' => 'INTERNAL-' . uniqid(),
                            'status'         => 'success',
                            'pin_code'       => $giftCard->code,
                            'domain'         => $domain,
                            'recipient'      => $recipient,
                            'product_name'   => $product->name,
                            'fulfilled_at'   => now()->toISOString(),
                        ];

                        $this->order->meta("fulfillment_artifact_{$item->id}_0", json_encode($artifact));
                        continue; // Success for internal gift card
                    } catch (\Exception $giftCardError) {
                        $allSuccess = false;
                        $this->order->meta("fulfillment_error_{$item->id}", json_encode(['error' => $giftCardError->getMessage()]));
                        continue;
                    }
                }

                Log::error("Failed to fulfill item {$item->id} for order {$this->order->id}: " . $e->getMessage(), [
                    'order_id'  => $this->order->id,
                    'item_id'   => $item->id,
                    'domain'    => $domain,
                    'recipient' => $recipient,
                ]);

                $allSuccess = false;

                // Store the error so the user and admin can see it
                $this->order->meta("fulfillment_error_{$item->id}", json_encode([
                    'error'      => $e->getMessage(),
                    'domain'     => $domain,
                    'recipient'  => $recipient,
                    'failed_at'  => now()->toISOString(),
                ]));
            }
        }

        if ($allSuccess) {
            $this->order->update([
                'status'    => 'completed',
                'is_closed' => true,
            ]);

            // Handle Referral Reward (Phase 7.3)
            if ($this->order->user && $this->order->user->referred_by) {
                $referrer = \App\Models\User::find($this->order->user->referred_by);
                if ($referrer) {
                    // Reward referrer with 2% of total order value as wallet credit
                    $bonus = $this->order->total * 0.02;
                    if ($bonus > 0) {
                        $referrer->deposit(
                            amount: $bonus, 
                            description: "Referral reward from " . $this->order->user->name . " (Order #" . $this->order->id . ")",
                            type: 'reward'
                        );
                        
                        // Send notification to referrer
                        \Filament\Notifications\Notification::make()
                            ->title('Referral Bonus Received!')
                            ->body("You earned $" . number_format($bonus, 2) . " from " . $this->order->user->name . "'s purchase.")
                            ->success()
                            ->sendToDatabase($referrer);
                    }
                }
            }

            Log::info("FulfillDigitalOrder completed successfully for Order #{$this->order->id}");
        } else {
            $this->order->update(['status' => 'failed']);
            Log::warning("FulfillDigitalOrder had failures for Order #{$this->order->id}");
            // Throw so the queue retries (up to $tries times)
            throw new \Exception("Order fulfillment had item failures for Order #{$this->order->id}.");
        }
    }
}
