<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\QuizResult;

class QuizResultNotification extends Notification
{
    use Queueable;

    public $quizResult;
    public $cour;

    public function __construct(QuizResult $quizResult, $cour)
    {
        $this->quizResult = $quizResult;
        $this->cour = $cour;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $passed = $this->quizResult->passed;
        $score = round($this->quizResult->score, 1);

        $subject = $passed ? '🎉 Félicitations ! Résultats de votre quiz' : '📊 Résultats de votre quiz';

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting('Bonjour ' . $notifiable->prenom . ' ' . $notifiable->nom . ',');

        if ($passed) {
            $mail->line('Félicitations ! Vous avez réussi le quiz de la formation "' . $this->cour->titre . '".')
                 ->line('**Votre score :** ' . $score . '%')
                 ->line('Vous pouvez maintenant accéder aux prochaines leçons ou recevoir votre certificat si vous avez terminé toute la formation.');
        } else {
            $mail->line('Vous avez passé le quiz de la formation "' . $this->cour->titre . '".')
                 ->line('**Votre score :** ' . $score . '%')
                 ->line('Le score minimum requis était de ' . $this->quizResult->quiz->passing_score . '%.')
                 ->line('Vous pouvez retenter le quiz pour améliorer votre score.');
        }

        $mail->action('Voir mes résultats détaillés', route('cour.detail', $this->cour->id))
             ->line('Continuez votre apprentissage !')
             ->salutation('L\'équipe Agrivision Academy');

        return $mail;
    }

    public function toArray($notifiable)
    {
        $passed = $this->quizResult->passed;
        $score = round($this->quizResult->score, 1);

        $title = $passed ? 'Quiz réussi !' : 'Résultats du quiz';
        $message = $passed
            ? 'Félicitations ! Vous avez obtenu ' . $score . '% au quiz de "' . $this->cour->titre . '"'
            : 'Vous avez obtenu ' . $score . '% au quiz de "' . $this->cour->titre . '". Score minimum requis : ' . $this->quizResult->quiz->passing_score . '%';

        return [
            'title' => $title,
            'message' => $message,
            'type' => 'quiz_result',
            'course_id' => $this->cour->id,
            'quiz_result_id' => $this->quizResult->id,
            'score' => $score,
            'passed' => $passed,
            'action_url' => route('cour.detail', $this->cour->id),
        ];
    }
}
