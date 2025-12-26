<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseSubmissionConfirmationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $cours;
    protected $action;
    protected $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct($cours, $action, $reason = null)
    {
        $this->cours = $cours;
        $this->action = $action;
        $this->reason = $reason;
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
        $mail = (new MailMessage)
            ->subject('Mise à jour de votre soumission de cours - Agrivision Academy');

        if ($this->action === 'approved') {
            $mail->greeting('Félicitations !')
                ->line('Votre cours "' . $this->cours->titre . '" a été approuvé par notre équipe.')
                ->line('Vous pouvez maintenant le publier sur la plateforme.')
                ->action('Voir mon cours', url('/cours/' . $this->cours->id . '/edit'))
                ->line('Merci pour votre contribution à Agrivision Academy !');
        } elseif ($this->action === 'rejected') {
            $mail->greeting('Mise à jour concernant votre soumission')
                ->line('Malheureusement, votre cours "' . $this->cours->titre . '" n\'a pas été approuvé.')
                ->line('Raison du refus : ' . $this->reason)
                ->line('Vous pouvez modifier votre cours et le soumettre à nouveau.')
                ->action('Modifier mon cours', url('/cours/' . $this->cours->id . '/edit'))
                ->line('N\'hésitez pas à nous contacter si vous avez des questions.');
        }

        return $mail;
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
            'action' => $this->action,
            'reason' => $this->reason,
        ];
    }
}
