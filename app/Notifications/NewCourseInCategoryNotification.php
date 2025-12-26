<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Cours;

class NewCourseInCategoryNotification extends Notification
{
    use Queueable;

    public $cour;
    public $categorie;

    public function __construct(Cours $cour, $categorie)
    {
        $this->cour = $cour;
        $this->categorie = $categorie;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🆕 Nouvelle formation disponible dans votre catégorie préférée')
            ->greeting('Bonjour ' . $notifiable->prenom . ' ' . $notifiable->nom . ',')
            ->line('Une nouvelle formation vient d\'être publiée dans la catégorie "' . $this->categorie->nom . '" que vous suivez.')
            ->line('**Formation :** ' . $this->cour->titre)
            ->line('**Description :** ' . Str::limit($this->cour->description, 100))
            ->line('**Durée :** ' . $this->cour->duree . ' heures')
            ->action('Voir la formation', route('cour.detail', $this->cour->id))
            ->line('Ne manquez pas cette opportunité d\'apprentissage !')
            ->salutation('L\'équipe Agrivision Academy');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Nouvelle formation disponible',
            'message' => 'Une nouvelle formation "' . $this->cour->titre . '" est disponible dans la catégorie ' . $this->categorie->nom,
            'type' => 'new_course',
            'course_id' => $this->cour->id,
            'category_id' => $this->categorie->id,
            'action_url' => route('cour.detail', $this->cour->id),
        ];
    }
}
