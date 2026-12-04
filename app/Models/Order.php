<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'destination_id',
        'order_code',
        'customer_name',
        'customer_phone',
        'visit_date',
        'total_price',
        'status',
        'checked_out_at',
    ];

    protected $casts = [
        'visit_date'     => 'date',
        'total_price'    => 'decimal:2',
        'checked_out_at' => 'datetime',
    ];

    /**
     * Generate kode pesanan unik dengan prefix JKT-.
     */
    public static function generateOrderCode(): string
    {
        do {
            $code = 'JKT-' . strtoupper(substr(uniqid(), -8));
        } while (self::where('order_code', $code)->exists());

        return $code;
    }

    /**
     * Relasi: Pesanan milik satu user (pembeli).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Pesanan milik satu destinasi.
     */
    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    /**
     * Relasi: Pesanan memiliki banyak detail.
     */
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * Relasi: Pesanan memiliki satu pembayaran.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Apakah pesanan sudah disetujui admin dan siap checkout.
     */
    public function canCheckout(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isCheckedOut(): bool
    {
        return $this->status === 'checked_out';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Label status pesanan dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'Menunggu Persetujuan',
            'approved'    => 'Disetujui',
            'checked_out' => 'Selesai Checkout',
            'paid'        => 'Lunas',
            'rejected'    => 'Ditolak',
            default       => ucfirst($this->status),
        };
    }

    /**
     * Kelas warna badge status.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'bg-amber-50 text-amber-700 border-amber-200',
            'approved'    => 'bg-blue-50 text-blue-700 border-blue-200',
            'checked_out' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'paid'        => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'rejected'    => 'bg-red-50 text-red-700 border-red-200',
            default       => 'bg-surface text-mid border-line',
        };
    }
}
