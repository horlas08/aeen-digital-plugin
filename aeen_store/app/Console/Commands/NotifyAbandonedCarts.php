<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use TomatoPHP\FilamentEcommerce\Models\Cart;
use App\Models\User;
use App\Notifications\AbandonedCartNotification;
use Illuminate\Support\Facades\Cache;

class NotifyAbandonedCarts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notify-abandoned-carts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify users who have left items in their cart for more than 24 hours.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for abandoned carts...');

        // Find cart items older than 24 hours that belong to a logged-in user
        $abandonedItems = Cart::whereNotNull('account_id')
            ->where('updated_at', '<=', now()->subHours(24))
            ->with('product')
            ->get();

        // Group by user
        $groupedCarts = $abandonedItems->groupBy('account_id');

        $notifiedCount = 0;

        foreach ($groupedCarts as $accountId => $items) {
            // Check if we already notified this user recently (e.g., within the last 3 days)
            $cacheKey = "abandoned_cart_notified_{$accountId}";
            
            if (!Cache::has($cacheKey)) {
                $user = User::find($accountId);
                
                if ($user) {
                    $user->notify(new AbandonedCartNotification($items));
                    
                    // Prevent spamming: don't notify again for 3 days
                    Cache::put($cacheKey, true, now()->addDays(3));
                    $notifiedCount++;
                    
                    $this->line("Notified user ID: {$accountId}");
                }
            }
        }

        $this->info("Abandoned cart check complete. Notified {$notifiedCount} users.");
    }
}
