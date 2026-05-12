<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Loan extends Model
{
    protected $fillable = [
        'book_id',
        'member_id',
        'loan_date',
        'due_date',
        'return_date',
        'status',
    ];

    protected $casts = [
        'loan_date'   => 'date',
        'due_date'    => 'date',
        'return_date' => 'date',
    ];

    // Un préstamo pertenece a un libro
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // Un préstamo pertenece a un miembro
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    // Un préstamo puede tener una multa
    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }
}
