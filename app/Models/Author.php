<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model
{
    protected $fillable = [
        'name',
        'nationality',
        'birth_date',
        'bio',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    // Un autor puede tener muchos libros
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
