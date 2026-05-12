<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'book_id',
        'member_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // Una reseña pertenece a un libro
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // Una reseña pertenece a un miembro
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
