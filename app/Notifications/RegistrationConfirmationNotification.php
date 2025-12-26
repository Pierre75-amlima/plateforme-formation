<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RegistrationConfirmationNotification extends Notification
{
    use Queueable;

    public $apprenant;

    public function __construct($apprenant)
    {
        $this->apprenant = $apprenant;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🎉 Bienvenue sur Agrivision Academy !')
            ->greeting('Bienvenue ' . $this->apprenant->prenom . ' ' . $this->apprenant->nom . ' !')
            ->line('Votre inscription sur Agrivision Academy a été confirmée avec succès.')
            ->line('Vous pouvez maintenant accéder à notre plateforme de formation en ligne et commencer votre apprentissage.')
            ->action('Accéder à mon compte', route('login'))
            ->line('Si vous avez des questions, n\'hésitez pas à nous contacter.')
            ->salutation('L\'équipe Agrivision Academy');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Inscription confirmée',
            'message' => 'Bienvenue sur Agrivision Academy ! Votre compte a été créé avec succès.',
            'type' => 'registration',
            'action_url' => route('dashboard-apprenant'),
        ];
    }
}
