<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

#[\Illuminate\Database\Eloquent\Attributes\Fillable([
    'name',
    'email',
    'password',
    'role',
])]
#[\Illuminate\Database\Eloquent\Attributes\Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function foodListings(): HasMany
    {
        return $this->hasMany(FoodListing::class);
    }

    public function foodClaims(): HasMany
    {
        return $this->hasMany(FoodClaim::class);
    }
}