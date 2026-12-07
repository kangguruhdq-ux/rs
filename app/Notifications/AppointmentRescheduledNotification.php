<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AppointmentRescheduledNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Appointment $appointment,
        public string $reason = '',
        public ?string $oldDate = null
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'APPOINTMENT_RESCHEDULED',
            'title' => 'Perubahan Jadwal Janji Temu Medis',
            'message' => "Janji temu kode {$this->appointment->booking_code} telah dialihkan ke tanggal {$this->appointment->appointment_date->format('d/m/Y')} dengan dokter {$this->appointment->doctor->full_name} di klinik {$this->appointment->clinic->name}. Alasan: {$this->reason}",
            'appointment_id' => $this->appointment->id,
            'booking_code' => $this->appointment->booking_code,
            'new_date' => $this->appointment->appointment_date->format('Y-m-d'),
            'doctor_name' => $this->appointment->doctor->full_name,
            'clinic_name' => $this->appointment->clinic->name,
            'rescheduled_at' => now()->toIso8601String(),
        ];
    }
}
