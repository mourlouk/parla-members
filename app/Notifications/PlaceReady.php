<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;

class PlaceReady extends Notification
{
    public function __construct(public string $community, public Carbon $until)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject(__('Your place on Parla is ready'))
            ->greeting(__('Hello :name,', ['name' => $notifiable->name]))
            ->line(__('A donor has paid for your place in “:community”. You have Parla Premium until :date.', ['community' => $this->community, 'date' => $this->until->translatedFormat('j F Y')]))
            ->line(__('Connect the Parla app with a code from your membership page, then join the community in the app with any name you like. Nobody there is told that your place is a gift.'))
            ->action(__('Open my membership'), route('membership.profile'))
            ->line(__('You keep the place each month while gifts last and you are in the community. If you do not join, it goes to someone else.'));
    }
}
