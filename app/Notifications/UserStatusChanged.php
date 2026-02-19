<?php

namespace App\Notifications;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class UserStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(protected User $user, protected string $oldStatus, protected string $newStatus)
    {
        //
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
        Log::info('User status change notification email sent', [
            'user_id' => $this->user->id,
            'email' => $this->user->email,
            'name' => $this->user->first_name . ' ' . $this->user->last_name,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus
        ]);

        $mailMessage = (new MailMessage)
            ->subject('Account Status Update');

        if ($this->newStatus === UserStatus::ACTIVE->value) {
            $mailMessage->line('Your account has been activated!')
                ->line('You can now log in to the system.')
                ->action('Log In', url('/login'));
        } elseif ($this->newStatus === UserStatus::DISABLED->value) {
            $mailMessage->line('Your account has been deactivated.')
                ->line('If you believe this is an error, please contact our support team.');
        } else {
            $mailMessage->line('Your account status has been updated.')
                ->line('Current status: ' . ucfirst($this->newStatus));
        }

        $mailMessage->line('Thank you for using our application!');

        return $mailMessage;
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
