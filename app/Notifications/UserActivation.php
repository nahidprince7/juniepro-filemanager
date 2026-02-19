<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserActivation extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The activation token.
     *
     * @var string
     */
    protected $token;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $token)
    {
        $this->token = $token;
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
        $url = route('password.setup', ['token' => $this->token]);

        return (new MailMessage)
            ->subject('Account Activation')
            ->greeting('Hello ' . $notifiable->first_name . '!')
            ->line('An account has been created for you on the Turbine platform.')
            ->line('Please click the button below to set your password and activate your account.')
            ->action('Set Password', $url)
            ->line('This activation link will expire in 24 hours.')
            ->line('If you did not request an account, no further action is required.');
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
