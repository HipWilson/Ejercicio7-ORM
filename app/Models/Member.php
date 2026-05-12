<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'membership_date',
        'active',
    ];

    protected $casts = [
        'membership_date' => 'date',
        'active'          => 'boolean',
    ];

    // Un miembro puede tener muchos préstamos
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // Un miembro puede escribir muchas reseñas
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
