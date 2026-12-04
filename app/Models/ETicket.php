<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ETicket extends Model
{
    use HasFactory;

    protected $table = 'e_tickets';

    protected $fillable = [
        'order_detail_id',
        'ticket_code',
        'ticket_status',
    ];

    /**
     * Relasi: E-ticket milik satu detail pesanan.
     */
    public function orderDetail(): BelongsTo
    {
        return $this->belongsTo(OrderDetail::class);
    }

    /**
     * Label status e-tiket dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->ticket_status) {
            'active'  => 'Aktif',
            'used'    => 'Sudah Digunakan',
            'expired' => 'Kedaluwarsa',
            default   => ucfirst($this->ticket_status),
        };
    }

    /**
     * Kelas Tailwind CSS untuk badge status e-tiket.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->ticket_status) {
            'active'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'used'    => 'bg-blue-50 text-blue-700 border-blue-200',
            'expired' => 'bg-surface text-mid border-line',
            default   => 'bg-surface text-mid border-line',
        };
    }
}
