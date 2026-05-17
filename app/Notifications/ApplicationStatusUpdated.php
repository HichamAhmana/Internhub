<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    protected $application;

    /**
     * Create a new notification instance.
     */
    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    /**
     * Get the notification's delivery channels.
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
        $internship = $this->application->internship;
        $status = ucfirst($this->application->status);

        $message = (new MailMessage)
            ->subject("Candidacy Update: {$internship->title} at {$internship->company_name}")
            ->greeting("Hello {$notifiable->name},")
            ->line("We are pleased to inform you that your application for the **{$internship->title}** placement position at **{$internship->company_name}** has been updated to:")
            ->line("**Status: {$status}**");

        if ($this->application->status === 'accepted') {
            $message->line("Congratulations! Since your application has been successfully accepted, you are now authorized to draft your official **Convention de Stage (Internship Agreement)**.")
                    ->line("Please navigate to your candidate dashboard to generate the tri-party agreement between yourself, the host company, and your university dean.");
        } elseif ($this->application->status === 'reviewing') {
            $message->line("The recruitment team is currently reviewing your profile and credentials. We will notify you as soon as further decisions are finalized.");
        }

        return $message
            ->action('Access Dashboard', route('dashboard'))
            ->line('Thank you for using InternHub to secure your professional placements.')
            ->salutation('Warm regards,  \nThe InternHub Placement Team');
    }
}
