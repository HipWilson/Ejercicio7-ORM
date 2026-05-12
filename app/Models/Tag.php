<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = [
        'name',
    ];

    // Una etiqueta puede estar en muchos libros (relación muchos a muchos)
    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'book_tag');
    }
}
