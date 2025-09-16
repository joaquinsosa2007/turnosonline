<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentNotification extends Notification
{
    use Queueable;

    protected $appointment;
    protected $type;

    public function __construct(Appointment $appointment, $type)
    {
        $this->appointment = $appointment;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['mail']; // si querés en BD: ['mail','database']
    }

    public function toMail($notifiable)
    {
        if ($this->type === 'confirmado') {
            return (new MailMessage)
                ->subject('Turno confirmado')
                ->line('Tu turno ha sido confirmado.')
                ->line('Doctor: ' . $this->appointment->doctor->name)
                ->line('Fecha: ' . $this->appointment->date)
                ->line('Hora: ' . $this->appointment->time);
        }

        if ($this->type === 'cancelado') {
            return (new MailMessage)
                ->subject('Turno cancelado')
                ->line('Tu turno ha sido cancelado.')
                ->line('Doctor: ' . $this->appointment->doctor->name)
                ->line('Fecha: ' . $this->appointment->date)
                ->line('Hora: ' . $this->appointment->time);
        }
    }
}
