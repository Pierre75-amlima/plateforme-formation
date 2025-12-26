<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class CourseApprovalNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $cours;

    /**
     * Create a new notification instance.
     */
    public function __construct($cours)
    {
        $this->cours = $cours;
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
            ->subject('Nouveau cours en attente d\'approbation - Agrivision Academy')
            ->greeting('Bonjour Administrateur,')
            ->line('Un nouveau cours a été soumis et nécessite votre approbation.')
            ->line('**Titre du cours :** ' . $this->cours->titre)
            ->line('**Formateur :** ' . $this->cours->user->nom . ' ' . $this->cours->user->prenom)
            ->line('**Catégorie :** ' . $this->cours->categorie->nom)
            ->line('**Description :** ' . Str::limit($this->cours->description, 100))
            ->action('Examiner le cours', url('/admin/courses/pending'))
            ->line('Veuillez examiner ce cours et l\'approuver ou le rejeter selon nos critères de qualité.')
            ->salutation('Cordialement, L\'équipe Agrivision Academy');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'cours_id' => $this->cours->id,
            'cours_titre' => $this->cours->titre,
            'formateur' => $this->cours->user->nom . ' ' . $this->cours->user->prenom,
            'type' => 'course_submission',
        ];
    }
}
