<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    protected $fillable = [
        'loan_id',
        'amount',
        'paid',
        'paid_at',
    ];

    protected $casts = [
        'amount'  => 'decimal:2',
        'paid'    => 'boolean',
        'paid_at' => 'date',
    ];

    // Una multa pertenece a un préstamo
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}
