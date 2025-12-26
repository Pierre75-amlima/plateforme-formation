<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RefusFormateur extends Notification
{
    use Queueable;

    public $formateur;
    public $motif;

    public function __construct($formateur, $motif = null)
    {
        $this->formateur = $formateur;
        $this->motif = $motif;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

        public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject('❌ Refus de votre demande Formateur Agrivision')
            ->greeting('Bonjour ' . $this->formateur->prenom . ' ' . $this->formateur->nom . ',')
            ->line('Nous sommes au regret de vous informer que votre demande pour devenir formateur sur Agrivision a été refusée.');

        if ($this->motif) {
            $mail->line('**Motif du refus :** ' . $this->motif);
        }

        $mail->line('Vous pouvez contacter l\'administration pour plus d\'informations ou pour toute question complémentaire.')
            ->salutation('L’équipe Agrivision');

        return $mail;
    }
}