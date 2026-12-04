<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'bank_name',
        'account_holder',
        'proof_of_payment',
        'payment_status',
        'rejection_note',
        'uploaded_at',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Relasi: Pembayaran milik satu pesanan.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi: Pembayaran diverifikasi oleh satu admin (user).
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Label status pembayaran dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'pending'  => 'Menunggu Verifikasi',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default    => ucfirst($this->payment_status),
        };
    }

    /**
     * Kelas Tailwind CSS untuk badge status pembayaran.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->payment_status) {
            'pending'  => 'bg-amber-50 text-amber-700 border-amber-200',
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'rejected' => 'bg-red-50 text-red-700 border-red-200',
            default    => 'bg-surface text-mid border-line',
        };
    }

    /**
     * Apakah bukti pembayaran sudah diunggah.
     */
    public function hasProof(): bool
    {
        return !empty($this->proof_of_payment);
    }
}
