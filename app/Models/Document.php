<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    public const TYPE_APPOINTMENT_CONFIRMATION = 'APPOINTMENT_CONFIRMATION';
    public const TYPE_INVOICE = 'INVOICE';
    public const TYPE_PRESCRIPTION = 'PRESCRIPTION';
    public const TYPE_LAB_RESULT = 'LAB_RESULT';
    public const TYPE_MEDICAL_SUMMARY = 'MEDICAL_SUMMARY';

    protected $fillable = [
        'document_code',
        'document_type',
        'patient_id',
        'title',
        'file_path',
        'checksum',
        'status',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public static function generateDocumentCode(string $typePrefix = 'DOC'): string
    {
        $datePart = date('Ymd');
        $random = strtoupper(bin2hex(random_bytes(3)));
        $candidate = "{$typePrefix}-{$datePart}-{$random}";

        while (static::where('document_code', $candidate)->exists()) {
            $random = strtoupper(bin2hex(random_bytes(3)));
            $candidate = "{$typePrefix}-{$datePart}-{$random}";
        }

        return $candidate;
    }
}
