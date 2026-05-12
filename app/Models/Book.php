<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    protected $fillable = [
        'title',
        'isbn',
        'year_published',
        'price',
        'stock',
        'available',
        'author_id',
        'publisher_id',
        'category_id',
    ];

    protected $casts = [
        'price'     => 'decimal:2',
        'available' => 'boolean',
        'stock'     => 'integer',
    ];

    // Un libro pertenece a un autor
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    // Un libro pertenece a una editorial
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    // Un libro pertenece a una categoría
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Un libro puede tener muchos préstamos
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // Un libro puede tener muchas reseñas
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Un libro puede tener muchas etiquetas (relación muchos a muchos)
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'book_tag');
    }
}
