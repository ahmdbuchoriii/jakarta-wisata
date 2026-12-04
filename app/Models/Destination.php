<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'address',
        'image',
        'opening_hours',
        'status',
    ];

    /**
     * Relasi: Destinasi milik satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: Destinasi memiliki banyak tiket.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Relasi: Destinasi memiliki banyak pesanan.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Tiket aktif saja.
     */
    public function activeTickets(): HasMany
    {
        return $this->hasMany(Ticket::class)->where('status', 'active');
    }

    /**
     * Harga tiket terendah untuk ditampilkan pada daftar wisata.
     */
    public function getMinPriceAttribute(): ?float
    {
        return $this->tickets()->where('status', 'active')->min('price');
    }

    /**
     * URL Gambar destinasi dengan fallback foto wisata Jakarta berkualitas tinggi.
     */
    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            return asset('storage/' . $this->image);
        }

        $fallbacks = [
            'monumen-nasional-monas'     => 'https://images.unsplash.com/photo-1555899434-94d1368aa7af?auto=format&fit=crop&w=1200&q=80',
            'kota-tua-jakarta'           => 'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?auto=format&fit=crop&w=1200&q=80',
            'taman-mini-indonesia-indah' => 'https://images.unsplash.com/photo-1584810359583-96fc3448beaa?auto=format&fit=crop&w=1200&q=80',
            'taman-impian-jaya-ancol'    => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
            'taman-margasatwa-ragunan'   => 'https://images.unsplash.com/photo-1534567153574-2b12153a87f0?auto=format&fit=crop&w=1200&q=80',
            'museum-nasional-indonesia'  => 'https://images.unsplash.com/photo-1565008447742-97f6f38c985c?auto=format&fit=crop&w=1200&q=80',
        ];

        return $fallbacks[$this->slug] ?? 'https://images.unsplash.com/photo-1555899434-94d1368aa7af?auto=format&fit=crop&w=1200&q=80';
    }
}
