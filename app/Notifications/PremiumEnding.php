<?php

namespace App\Notifications;

use App\Models\Subscription;
use App\Support\Premium;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PremiumEnding extends Notification
{
    public function __construct(public Subscription $subscription)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $date = $this->subscription->ends_at->translatedFormat('j F Y');

        if ($this->subscription->provider === Subscription::DONATION) {
            return (new MailMessage())
                ->subject(__('Your place on Parla is paid until :date', ['date' => $date]))
                ->greeting(__('Hello :name,', ['name' => $notifiable->name]))
                ->line(__('A donor paid for your Parla Premium until :date. It has not been extended so far.', ['date' => $date]))
                ->line(__('If a gift for your community allows it and you are still a member there, it is extended by itself. If not, you keep your free account and go back in line for the next gift.'))
                ->action(__('See my place'), route('membership.place'))
                ->line(__('You can also buy Premium yourself at any time. Nothing is ever charged by itself.'));
        }

        return (new MailMessage())
            ->subject(__('Your Parla Premium ends on :date', ['date' => $date]))
            ->greeting(__('Hello :name,', ['name' => $notifiable->name]))
            ->line(__('Your Parla Premium is paid until :date.', ['date' => $date]))
            ->line(__('It does not renew by itself, and nothing will be charged. To keep :benefits, buy another period. If you buy before that date, the new time is added to what you have left.', ['benefits' => Premium::summary()]))
            ->action(__('Renew Premium'), route('membership.profile'))
            ->line(__('If you would rather not, there is nothing to do: your account stays, as a free account.'));
    }
}
