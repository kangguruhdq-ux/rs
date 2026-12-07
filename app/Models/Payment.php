<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const STATUS_PENDING = 'PENDING';
    public const STATUS_PAID = 'PAID';
    public const STATUS_FAILED = 'FAILED';
    public const STATUS_REFUNDED = 'REFUNDED';

    protected $fillable = [
        'payment_number',
        'receipt_number',
        'invoice_id',
        'payment_method',
        'amount',
        'refund_amount',
        'refund_reason',
        'refunded_by',
        'refunded_at',
        'payment_date',
        'transaction_id',
        'idempotency_key',
        'status',
        'payload',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'refund_amount' => 'decimal:2',
            'refunded_at' => 'datetime',
            'payment_date' => 'datetime',
            'payload' => 'array',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function refundedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'refunded_by');
    }

    public static function generatePaymentNumber(string $date = null): string
    {
        $date = $date ?: date('Y-m-d');
        $datePart = str_replace('-', '', $date);
        $prefix = "PAY-{$datePart}-";

        $latest = static::where('payment_number', 'LIKE', "{$prefix}%")
            ->orderBy('payment_number', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->payment_number);
            $seq = (int) end($parts);
            $next = $seq + 1;
        } else {
            $next = 1;
        }

        $candidate = sprintf('%s%04d', $prefix, $next);

        while (static::where('payment_number', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%04d', $prefix, $next);
        }

        return $candidate;
    }

    public static function generateReceiptNumber(string $date = null): string
    {
        $date = $date ?: date('Y-m-d');
        $datePart = str_replace('-', '', $date);
        $prefix = "KW-{$datePart}-";

        $latest = static::where('receipt_number', 'LIKE', "{$prefix}%")
            ->orderBy('receipt_number', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->receipt_number);
            $seq = (int) end($parts);
            $next = $seq + 1;
        } else {
            $next = 1;
        }

        $candidate = sprintf('%s%04d', $prefix, $next);

        while (static::where('receipt_number', $candidate)->exists()) {
            $next++;
            $candidate = sprintf('%s%04d', $prefix, $next);
        }

        return $candidate;
    }
}
