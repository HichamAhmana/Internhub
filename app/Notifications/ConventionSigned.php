<?php

namespace App\Notifications;

use App\Models\Convention;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConventionSigned extends Notification implements ShouldQueue
{
    use Queueable;

    protected $convention;
    protected $signerRole;
    protected $signerName;

    /**
     * Create a new notification instance.
     */
    public function __construct(Convention $convention, string $signerRole, string $signerName)
    {
        $this->convention = $convention;
        $this->signerRole = $signerRole;
        $this->signerName = $signerName;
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
        $application = $this->convention->application;
        $internship = $application->internship;
        $statusText = $this->convention->signing_status;

        return (new MailMessage)
            ->subject("Signature Update: Internship Agreement - {$internship->company_name}")
            ->greeting("Hello {$notifiable->name},")
            ->line("A new signature has been securely sealed on the **Convention de Stage** for the placement at **{$internship->company_name}**.")
            ->line("- **Signing Entity:** " . ucfirst($this->signerRole) . " ({$this->signerName})")
            ->line("- **Current Status:** {$statusText}")
            ->line("You can view the full legal agreement, download the signed copies, or track remaining approvals directly from your dashboard.")
            ->action('View Digital Agreement', route('conventions.show', $this->convention))
            ->line('All digital signatures via InternHub are cryptographically logged and legally binding.')
            ->salutation('Warm regards,  \nThe InternHub Placement Team');
    }
}
