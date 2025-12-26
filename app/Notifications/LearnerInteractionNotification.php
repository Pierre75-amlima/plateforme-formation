<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Cours;
use App\Models\User;

class LearnerInteractionNotification extends Notification
{
    use Queueable;

    public $cour;
    public $learner;
    public $interactionType;
    public $details;

    public function __construct(Cours $cour, User $learner, $interactionType, $details = [])
    {
        $this->cour = $cour;
        $this->learner = $learner;
        $this->interactionType = $interactionType;
        $this->details = $details;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $subject = $this->getSubject();
        $message = $this->getMessage();

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting('Bonjour ' . $notifiable->prenom . ' ' . $notifiable->nom . ',');

        $mail->line($message);

        if (isset($this->details['score'])) {
            $mail->line('**Score obtenu :** ' . $this->details['score'] . '%');
        }

        if (isset($this->details['lesson_title'])) {
            $mail->line('**Leçon :** ' . $this->details['lesson_title']);
        }

        $mail->action('Voir les détails', route('cour.detail', $this->cour->id))
             ->line('Gardez un œil sur l\'engagement de vos apprenants !')
             ->salutation('L\'équipe Agrivision Academy');

        return $mail;
    }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->getTitle(),
            'message' => $this->getMessage(),
            'type' => 'learner_interaction',
            'course_id' => $this->cour->id,
            'learner_id' => $this->learner->id,
            'learner_name' => $this->learner->prenom . ' ' . $this->learner->nom,
            'interaction_type' => $this->interactionType,
            'details' => $this->details,
            'action_url' => route('cour.detail', $this->cour->id),
        ];
    }

    private function getSubject()
    {
        switch ($this->interactionType) {
            case 'quiz_completed':
                return '📊 Un apprenant a terminé un quiz';
            case 'lesson_completed':
                return '📖 Un apprenant a terminé une leçon';
            case 'course_started':
                return '🚀 Un apprenant a commencé votre formation';
            case 'course_completed':
                return '🎓 Un apprenant a terminé votre formation';
            default:
                return '👤 Interaction apprenant';
        }
    }

    private function getTitle()
    {
        switch ($this->interactionType) {
            case 'quiz_completed':
                return 'Quiz terminé';
            case 'lesson_completed':
                return 'Leçon terminée';
            case 'course_started':
                return 'Formation commencée';
            case 'course_completed':
                return 'Formation terminée';
            default:
                return 'Interaction apprenant';
        }
    }

    private function getMessage()
    {
        $learnerName = $this->learner->prenom . ' ' . $this->learner->nom;

        switch ($this->interactionType) {
            case 'quiz_completed':
                $score = isset($this->details['score']) ? ' avec un score de ' . $this->details['score'] . '%' : '';
                return $learnerName . ' a terminé le quiz de votre formation "' . $this->cour->titre . '"' . $score . '.';

            case 'lesson_completed':
                $lesson = isset($this->details['lesson_title']) ? ' "' . $this->details['lesson_title'] . '"' : '';
                return $learnerName . ' a terminé la leçon' . $lesson . ' de votre formation "' . $this->cour->titre . '".';

            case 'course_started':
                return $learnerName . ' a commencé votre formation "' . $this->cour->titre . '".';

            case 'course_completed':
                return 'Félicitations ! ' . $learnerName . ' a terminé votre formation "' . $this->cour->titre . '".';

            default:
                return $learnerName . ' a interagi avec votre formation "' . $this->cour->titre . '".';
        }
    }
}
