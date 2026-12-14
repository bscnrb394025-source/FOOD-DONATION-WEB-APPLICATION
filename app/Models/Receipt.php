<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receipt extends Model
{
    protected $primaryKey = 'receipt_id';

    protected $fillable = [
        'match_id',
        'receipt_number',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(
            DonationMatch::class,
            'match_id',
            'match_id'
        );
    }
}
