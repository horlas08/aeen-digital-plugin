<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AbandonedCartNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $cartItems;

    /**
     * Create a new notification instance.
     */
    public function __construct($cartItems)
    {
        $this->cartItems = $cartItems;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $productNames = $this->cartItems->map(function ($item) {
            return $item->product ? $item->product->name : 'Digital Product';
        })->take(3)->implode(', ');
        
        if ($this->cartItems->count() > 3) {
            $productNames .= ' and more...';
        }

        return (new MailMessage)
            ->subject('You left something behind in your cart! 🛒')
            ->greeting('Hi ' . $notifiable->name . '!')
            ->line('We noticed you left some digital items in your cart, including:')
            ->line('**' . $productNames . '**')
            ->line('These products are ready for instant delivery as soon as you complete your purchase.')
            ->action('Complete Your Purchase', url('/cart'))
            ->line('If you have any questions or need help, just reply to this email!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
