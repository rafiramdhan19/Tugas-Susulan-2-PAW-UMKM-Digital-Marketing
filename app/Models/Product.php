<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'seller_id', 'category_id', 'name', 'description', 'price',
        'stock', 'weight', 'photo', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function seller(): BelongsTo   { return $this->belongsTo(User::class, 'seller_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? Storage::disk('public')->url($this->photo)
            : 'https://placehold.co/600x400?text=UMKM';
    }
}
