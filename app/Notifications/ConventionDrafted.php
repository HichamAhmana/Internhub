<?php

namespace App\Notifications;

use App\Models\Convention;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConventionDrafted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $convention;

    /**
     * Create a new notification instance.
     */
    public function __construct(Convention $convention)
    {
        $this->convention = $convention;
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
        $student = $application->user;

        return (new MailMessage)
            ->subject("Action Required: Internship Agreement Drafted - {$student->name}")
            ->greeting("Hello {$notifiable->name},")
            ->line("This is to inform you that **{$student->name}** has drafted their official **Convention de Stage** (Tri-Party Internship Agreement) for the **{$internship->title}** placement.")
            ->line("Summary of terms:")
            ->line("- **Host Organization:** {$internship->company_name}")
            ->line("- **Duration:** {$this->convention->start_date->format('d/m/Y')} to {$this->convention->end_date->format('d/m/Y')}")
            ->line("- **Stipend:** " . number_format($this->convention->stipend_amount) . " MAD / month")
            ->line("The student has already securely signed the agreement via their InternHub account. Please review the legal articles and authorize the placement with your corporate stamp.")
            ->action('Review & Stamp Agreement', route('conventions.show', $this->convention))
            ->line('Thank you for partnering with InternHub to source elite talent.')
            ->salutation('Warm regards,  \nThe InternHub Corporate Relations Team');
    }
}
