<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LiveSessionInvitationNotification extends Notification
{
    use Queueable;

    public $session;
    public $cour;
    public $formateur;

    public function __construct($session, $cour, $formateur)
    {
        $this->session = $session;
        $this->cour = $cour;
        $this->formateur = $formateur;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('📹 Invitation à une session live')
            ->greeting('Bonjour ' . $notifiable->prenom . ' ' . $notifiable->nom . ',')
            ->line('Vous êtes invité(e) à participer à une session de visioconférence en direct.')
            ->line('**Formation :** ' . $this->cour->titre)
            ->line('**Session :** ' . $this->session['title'])
            ->line('**Date et heure :** ' . $this->session['date'] . ' à ' . $this->session['time'])
            ->line('**Formateur :** ' . $this->formateur->prenom . ' ' . $this->formateur->nom)
            ->line('**Description :** ' . ($this->session['description'] ?? 'Session interactive avec le formateur'))
            ->action('Rejoindre la session', $this->session['link'])
            ->line('Préparez vos questions ! Cette session sera l\'occasion d\'interagir directement avec le formateur.')
            ->line('Note : Le lien sera actif 15 minutes avant le début de la session.')
            ->salutation('L\'équipe Agrivision Academy');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Session live programmée',
            'message' => 'Vous êtes invité à la session "' . $this->session['title'] . '" de "' . $this->cour->titre . '" le ' . $this->session['date'] . ' à ' . $this->session['time'],
            'type' => 'live_session',
            'course_id' => $this->cour->id,
            'session_title' => $this->session['title'],
            'session_date' => $this->session['date'],
            'session_time' => $this->session['time'],
            'session_link' => $this->session['link'],
            'action_url' => $this->session['link'],
        ];
    }
}
