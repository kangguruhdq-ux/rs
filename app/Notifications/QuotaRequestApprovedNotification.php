<?php

namespace App\Notifications;

use App\Models\QuotaRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuotaRequestApprovedNotification extends Notification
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
            'type' => 'QUOTA_REQUEST_APPROVED',
            'title' => 'Permohonan Kuota Disetujui',
            'message' => "Permohonan penambahan kuota +{$this->quotaRequest->additional_quota} untuk dokter {$this->quotaRequest->doctor->full_name} di klinik {$this->quotaRequest->clinic->name} telah disetujui (ACC).",
            'quota_request_id' => $this->quotaRequest->id,
            'approved_at' => now()->toIso8601String(),
        ];
    }
}
