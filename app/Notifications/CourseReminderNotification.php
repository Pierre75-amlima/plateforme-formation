<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Cours;

class CourseReminderNotification extends Notification
{
    use Queueable;

    public $cour;
    public $progress;
    public $daysSinceLastAccess;

    public function __construct(Cours $cour, $progress = 0, $daysSinceLastAccess = 0)
    {
        $this->cour = $cour;
        $this->progress = $progress;
        $this->daysSinceLastAccess = $daysSinceLastAccess;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('⏰ Rappel : Continuez votre formation')
            ->greeting('Bonjour ' . $notifiable->prenom . ' ' . $notifiable->nom . ',')
            ->line('Il y a ' . $this->daysSinceLastAccess . ' jours que vous n\'avez pas accédé à votre formation.')
            ->line('**Formation :** ' . $this->cour->titre)
            ->line('**Progression actuelle :** ' . round($this->progress, 1) . '%')
            ->line('Ne laissez pas votre apprentissage en suspens ! Quelques minutes par jour suffisent pour progresser.')
            ->action('Continuer ma formation', route('cour.detail', $this->cour->id))
            ->line('Votre succès est important pour nous. Reprenez où vous en étiez !')
            ->salutation('L\'équipe Agrivision Academy');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Rappel de formation',
            'message' => 'Il y a ' . $this->daysSinceLastAccess . ' jours que vous n\'avez pas accédé à "' . $this->cour->titre . '" (Progression : ' . round($this->progress, 1) . '%)',
            'type' => 'course_reminder',
            'course_id' => $this->cour->id,
            'progress' => $this->progress,
            'days_since_access' => $this->daysSinceLastAccess,
            'action_url' => route('cour.detail', $this->cour->id),
        ];
    }
}
