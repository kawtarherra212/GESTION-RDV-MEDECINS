<?php

namespace App\Mail; 

use App\Models\Appointment; 
use Illuminate\Bus\Queueable; // Permet de mettre l'envoi de l'email dans une file d'attente (queue)
use Illuminate\Mail\Mailable; // Classe de base pour créer un email dans Laravel
use Illuminate\Mail\Mailables\Content; // Permet de définir le contenu de l'email
use Illuminate\Mail\Mailables\Envelope; // Permet de définir les informations générales de l'email (ex: sujet)
use Illuminate\Queue\SerializesModels; // Permet de sérialiser les modèles quand ils sont envoyés dans une queue

class AppointmentConfirmed extends Mailable 
{
    use Queueable, SerializesModels; 
    // Traits utilisés pour permettre l'utilisation des queues et la sérialisation des modèles

    public $appointment; 
    

    public function __construct(Appointment $appointment)
    {
        
        $this->appointment = $appointment;
    }

    public function envelope(): Envelope
    {
        //  informations principales de l'email
        return new Envelope(
            subject: 'Rendez-vous Confirmé - MediCare', 
           
        );
    }

    public function content(): Content
    {
        
        return new Content(
            view: 'emails.appointment-confirmed', 
           
            with: [
               

                'patientName' => $this->appointment->patient->name,
                

                'doctorName' => $this->appointment->doctor->user->name,
               
                'date' => \Carbon\Carbon::parse($this->appointment->slot->date)->format('d/m/Y'),
                // Date du rendez-vous formatée (jour/mois/année)
                // Carbon est une bibliothèque utilisée pour manipuler les dates

                'time' => \Carbon\Carbon::parse($this->appointment->slot->start_time)->format('H:i'),
                // Heure du rendez-vous formatée (heure:minute)
            ]
        );
    }

    public function attachments(): array
    {
        // Cette méthode permet d'ajouter des pièces jointes à l'email
       
        return [];
    }
}