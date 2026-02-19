<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewUserRegistered extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The newly registered user.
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
            ->subject('New User Registration')
            ->greeting('Hello Admin!')
            ->line('A new user has been registered on the Turbine platform.')
            ->line('User Details:')
            ->line('Name: ' . $this->user->first_name . ' ' . $this->user->last_name)
            ->line('Email: ' . $this->user->email)
            ->line('Company: ' . ($this->user->company ?? 'N/A'))
            ->line('Phone: ' . ($this->user->phone_number ?? 'N/A'))
            ->line('Status: ' . $this->user->status->value)
            ->line('Registration Date: ' . $this->user->created_at->format('Y-m-d H:i:s'))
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
