<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = [
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'batal' => 'Dibatalkan',
    ];

    protected $fillable = ['code', 'user_id', 'status', 'customer_name', 'phone', 'address', 'note', 'total'];

    protected $casts = ['total' => 'integer'];

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRupiahAttribute(): string
    {
        return 'Rp '.number_format($this->total, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'baru' => 'bg-amber-100 text-amber-800',
            'diproses' => 'bg-sky-100 text-sky-800',
            'dikirim' => 'bg-indigo-100 text-indigo-800',
            'selesai' => 'bg-emerald-100 text-emerald-800',
            default => 'bg-stone-200 text-stone-600',
        };
    }

    /** Kode pesanan unik yang mudah dibaca, contoh PA-241208-K3F9. */
    public static function newCode(): string
    {
        do {
            $code = 'PA-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (static::where('code', $code)->exists());

        return $code;
    }
}
