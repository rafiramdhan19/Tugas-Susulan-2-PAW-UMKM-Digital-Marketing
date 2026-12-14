<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'store_name', 'phone', 'address',
        'destination_id', 'destination_label', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function isAdmin(): bool  { return $this->role === 'admin'; }
    public function isSeller(): bool { return $this->role === 'seller'; }
    public function isBuyer(): bool  { return $this->role === 'buyer'; }

    public function products(): HasMany   { return $this->hasMany(Product::class, 'seller_id'); }
    public function cartItems(): HasMany  { return $this->hasMany(CartItem::class); }
    public function purchases(): HasMany  { return $this->hasMany(Order::class, 'buyer_id'); }
    public function sales(): HasMany      { return $this->hasMany(Order::class, 'seller_id'); }
}