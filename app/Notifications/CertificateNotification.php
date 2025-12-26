<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Certificat;

class CertificateNotification extends Notification
{
    use Queueable;

    public $certificat;
    public $cour;

    public function __construct(Certificat $certificat, $cour)
    {
        $this->certificat = $certificat;
        $this->cour = $cour;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🎓 Félicitations ! Votre certificat est disponible')
            ->greeting('Félicitations ' . $notifiable->prenom . ' ' . $notifiable->nom . ' !')
            ->line('Vous avez terminé avec succès la formation "' . $this->cour->titre . '".')
            ->line('**Numéro de certificat :** ' . $this->certificat->certificate_number)
            ->line('**Score obtenu :** ' . $this->certificat->score_obtenu . '%')
            ->line('**Date d\'émission :** ' . $this->certificat->date_emission->format('d/m/Y'))
            ->action('Télécharger mon certificat', route('certificates.download', $this->certificat->id))
            ->line('Ce certificat atteste de vos compétences acquises. Vous pouvez le télécharger et l\'imprimer à tout moment depuis votre tableau de bord.')
            ->line('Continuez votre apprentissage avec d\'autres formations !')
            ->salutation('L\'équipe Agrivision Academy');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Certificat disponible !',
            'message' => 'Félicitations ! Votre certificat pour "' . $this->cour->titre . '" est maintenant disponible.',
            'type' => 'certificate',
            'certificate_id' => $this->certificat->id,
            'course_id' => $this->cour->id,
            'certificate_number' => $this->certificat->certificate_number,
            'score' => $this->certificat->score_obtenu,
            'action_url' => route('certificates.download', $this->certificat->id),
        ];
    }
}
