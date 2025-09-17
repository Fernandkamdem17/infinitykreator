<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class QuoteTraitement extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public $mailData)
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
        return (new MailMessage)
            ->subject('Nouvelle demande de devis - InfinityKreator')
            ->greeting('Bonjour,')
            ->line('Vous avez reçu une nouvelle demande de devis depuis le formulaire de votre site.')
            ->line('**Service :** ' . $this->mailData['service'])
            ->line('**Date souhaitée :** ' . $this->mailData['date'])
            ->line('**Projet :** ' . $this->mailData['project'])
            ->line('**Téléphone :** ' . $this->mailData['phone'])
            ->line('**Email :** ' . $this->mailData['email'])
            ->action('Répondre au visiteur', 'mailto:' . $this->mailData['email'])
            ->salutation('Cordialement, L’équipe InfinityKreator');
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
