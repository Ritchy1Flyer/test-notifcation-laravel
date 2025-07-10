<?php

namespace App\Notifications;

use App\Models\PharmacyRequestMedication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MedicationRejected extends Notification implements ShouldQueue
{
    use Queueable;

    protected $requestMedication;

    public function __construct(PharmacyRequestMedication $requestMedication)
    {
        $this->requestMedication = $requestMedication;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Médicament rejeté - ' . $this->requestMedication->pharmacyRequest->request_number)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Votre demande de médicament a été rejetée.')
            ->line('**Médicament:** ' . $this->requestMedication->medication->name)
            ->line('**Raison:** ' . ($this->requestMedication->notes ?? 'Non spécifiée'))
            ->line('**Demande:** ' . $this->requestMedication->pharmacyRequest->request_number)
            ->action('Voir la demande', route('pharmacy-requests.show', $this->requestMedication->pharmacyRequest))
            ->line('N\'hésitez pas à nous contacter pour plus d\'informations.');
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'medication_rejected',
            'medication_name' => $this->requestMedication->medication->name,
            'notes' => $this->requestMedication->notes,
            'request_number' => $this->requestMedication->pharmacyRequest->request_number,
            'request_id' => $this->requestMedication->pharmacyRequest->id,
        ];
    }
}
