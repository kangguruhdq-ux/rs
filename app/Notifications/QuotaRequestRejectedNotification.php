<?php

namespace App\Notifications;

use App\Models\QuotaRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuotaRequestRejectedNotification extends Notification
{
    use Queueable;

    public function __construct(public QuotaRequest $quotaRequest)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'QUOTA_REQUEST_REJECTED',
            'title' => 'Permohonan Kuota Ditolak',
            'message' => "Permohonan penambahan kuota untuk dokter {$this->quotaRequest->doctor->full_name} di klinik {$this->quotaRequest->clinic->name} ditolak. Alasan: {$this->quotaRequest->rejection_reason}",
            'quota_request_id' => $this->quotaRequest->id,
            'rejection_reason' => $this->quotaRequest->rejection_reason,
            'rejected_at' => now()->toIso8601String(),
        ];
    }
}
