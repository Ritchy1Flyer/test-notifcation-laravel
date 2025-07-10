<?php

namespace App\Notifications;

use App\Models\PharmacyRequestMedication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MedicationApproved extends Notification implements ShouldQueue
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
            ->subject('Médicament approuvé - ' . $this->requestMedication->pharmacyRequest->request_number)
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Votre demande de médicament a été approuvée.')
            ->line('**Médicament:** ' . $this->requestMedication->medication->name)
            ->line('**Quantité approuvée:** ' . $this->requestMedication->quantity_approved)
            ->line('**Demande:** ' . $this->requestMedication->pharmacyRequest->request_number)
            ->action('Voir la demande', route('pharmacy-requests.show', $this->requestMedication->pharmacyRequest))
            ->line('Merci de votre confiance !');
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'medication_approved',
            'medication_name' => $this->requestMedication->medication->name,
            'quantity_approved' => $this->requestMedication->quantity_approved,
            'request_number' => $this->requestMedication->pharmacyRequest->request_number,
            'request_id' => $this->requestMedication->pharmacyRequest->id,
        ];
    }
}
