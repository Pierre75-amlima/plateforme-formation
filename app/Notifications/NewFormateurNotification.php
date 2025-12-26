<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewFormateurNotification extends Notification
{
    use Queueable;

    public $formateur;

    public function __construct($formateur)
    {
        $this->formateur = $formateur;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🆕 Nouvelle candidature Formateur sur Agrivision')
            ->greeting('Bonjour Administrateur,')
            ->line('Un nouvel individu vient de postuler pour le rôle de formateur sur votre plateforme Agrivision.')
            ->line('**Nom :** ' . $this->formateur->nom)
            ->line('**Prénom :** ' . $this->formateur->prenom)
            ->line('**Email :** ' . $this->formateur->email)
            ->line('**Téléphone :** ' . $this->formateur->telephone)
            ->line('**Domaine de formation :** ' . $this->formateur->domaine_formation)
            ->action('Voir la candidature', url('/admin/formateurs'))
            ->line('Merci de consulter la plateforme pour plus de détails.')
            ->salutation('L’équipe Agrivision');
    }
}