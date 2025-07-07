<?php

namespace App\Notifications;

use App\Models\PharmacyRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PharmacyRequestStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    protected $pharmacyRequest;

    public function __construct(PharmacyRequest $pharmacyRequest)
    {
        $this->pharmacyRequest = $pharmacyRequest;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $status = $this->pharmacyRequest->status;
        $statusText = $status === 'approved' ? 'approuvée' : 'rejetée';
        $color = $status === 'approved' ? 'success' : 'error';

        $mail = (new MailMessage)
            ->subject("Demande de pharmacie {$statusText}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("Votre demande de pharmacie #{$this->pharmacyRequest->request_number} a été {$statusText}.")
            ->line("**Médicaments demandés :** {$this->pharmacyRequest->medications}")
            ->line("**Date de la demande :** {$this->pharmacyRequest->created_at->format('d/m/Y à H:i')}")
            ->line("**Date de validation :** {$this->pharmacyRequest->validated_at->format('d/m/Y à H:i')}");

        if ($this->pharmacyRequest->admin_comment) {
            $mail->line("**Commentaire de l'administrateur :** {$this->pharmacyRequest->admin_comment}");
        }

        if ($status === 'approved') {
            $mail->line('Vous pouvez maintenant procéder à l\'achat de vos médicaments.')
                ->action('Voir ma demande', route('pharmacy-requests.show', $this->pharmacyRequest))
                ->success();
        } else {
            $mail->line('N\'hésitez pas à soumettre une nouvelle demande si nécessaire.')
                ->action('Nouvelle demande', route('pharmacy-requests.create'))
                ->error();
        }

        return $mail->line('Merci d\'utiliser notre service de gestion des demandes de pharmacie.');
    }

    public function toArray($notifiable)
    {
        return [
            'pharmacy_request_id' => $this->pharmacyRequest->id,
            'request_number' => $this->pharmacyRequest->request_number,
            'status' => $this->pharmacyRequest->status,
            'admin_comment' => $this->pharmacyRequest->admin_comment,
            'message' => "Votre demande #{$this->pharmacyRequest->request_number} a été " .
                ($this->pharmacyRequest->status === 'approved' ? 'approuvée' : 'rejetée')
        ];
    }
}
