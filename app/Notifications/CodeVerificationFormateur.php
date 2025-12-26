<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CodeVerificationFormateur extends Notification
{
    use Queueable;

    public $formateur;
    public $code;

    public function __construct($formateur, $code)
    {
        $this->formateur = $formateur;
        $this->code = $code;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🎓 Votre code de vérification Formateur Agrivision')
            ->greeting('Bonjour ' . $this->formateur->prenom . ' ' . $this->formateur->nom . ',')
            ->line('Félicitations, votre demande pour devenir formateur sur Agrivision a été acceptée !')
            ->line('Voici votre code de vérification personnel :')
            ->line('')
            ->line('➡️ **' . $this->code . '** ⬅️')
            ->line('')
            ->action('Finaliser mon inscription', route('login')) // <-- Utilise la route nommée 'login'
            ->line('Veuillez saisir ce code lors de votre première connexion pour activer votre compte formateur.')
            ->line('Bienvenue dans la communauté des formateurs Agrivision et merci pour votre engagement !')
            ->salutation('L’équipe Agrivision');
    }
}