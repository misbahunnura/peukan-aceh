<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stall extends Model
{
    protected $fillable = ['name', 'slug', 'owner', 'village', 'description', 'whatsapp', 'region', 'story', 'photo'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}