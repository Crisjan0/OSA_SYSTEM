<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApprovalPendingNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return list<string>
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
            ->subject('Your Account is Pending Approval - Student Affairs System')
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('Thank you for signing in to the Student Affairs System.')
            ->line('Your account is currently pending approval from the Office of Student Affairs.')
            ->line('You will receive another email once your account has been approved.')
            ->line('Please wait for approval before you can access the system.')
            ->line('If you have any questions, please contact the Office of Student Affairs.')
            ->salutation('Thank you,\nStudent Affairs System');
    }
}
