<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserProfileActivated extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The user who activated their profile.
     *
     * @var \App\Models\User
     */
    protected $user;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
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
        return (new MailMessage)
            ->subject('User Profile Activated')
            ->greeting('Hello Admin!')
            ->line('A user has activated their profile by setting their password on the Turbine platform.')
            ->line('User Details:')
            ->line('Name: ' . $this->user->first_name . ' ' . $this->user->last_name)
            ->line('Email: ' . $this->user->email)
            ->line('Company: ' . ($this->user->company ?? 'N/A'))
            ->line('Phone: ' . ($this->user->phone_number ?? 'N/A'))
            ->line('Status: ' . $this->user->status->value)
            ->line('Activation Date: ' . now()->format('Y-m-d H:i:s'))
            ->action('View User', route('admin.users.edit', $this->user))
            ->line('Thank you for using our application!');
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
