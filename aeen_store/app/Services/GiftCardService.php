<?php

namespace App\Services;

use App\Models\User;
use TomatoPHP\FilamentEcommerce\Models\GiftCard;
use Illuminate\Support\Str;

class GiftCardService
{
    /**
     * Create a new gift card.
     */
    public function create(string $name, float $balance): GiftCard
    {
        return GiftCard::create([
            'name' => $name,
            'code' => 'AEEN-' . strtoupper(Str::random(12)),
            'balance' => $balance,
            'is_activated' => true,
        ]);
    }

    /**
     * Redeem a gift card to a user's wallet.
     */
    public function redeem(string $code, User $user): bool
    {
        $giftCard = GiftCard::where('code', $code)
            ->where('is_activated', true)
            ->where('balance', '>', 0)
            ->first();

        if (!$giftCard) {
            throw new \Exception("Invalid or already used gift card.");
        }

        $balance = $giftCard->balance;

        // Deposit to user wallet
        $user->deposit(
            amount: $balance,
            description: "Gift card redemption ({$code})",
            type: 'giftcard'
        );

        // Deactivate or empty gift card
        $giftCard->update([
            'balance' => 0,
            'is_activated' => false
        ]);

        return true;
    }
}
