<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactTraitement extends Notification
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
            ->subject('Nouvelle demande de contact - InfinityKreator')
            ->greeting('Bonjour,')
            ->line('Vous avez reçu une nouvelle demande depuis le formulaire de contact de votre site.')
            ->line('**Nom du visiteur :** ' . $this->mailData['nom'])
            ->line('**Email :** ' . $this->mailData['email'])
            ->line('**Message :** ' . $this->mailData['message'])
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
