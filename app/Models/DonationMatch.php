<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DonationMatch extends Model
{
    protected $table = 'matches';

    protected $primaryKey = 'match_id';

    protected $fillable = [
        'donation_id',
        'request_id',
        'match_date',
        'delivery_status',
        'confirmation_date',
        'donor_confirmed_at',
        'recipient_confirmed_at',
    ];

    protected $casts = [
        'match_date' => 'datetime',
        'confirmation_date' => 'datetime',
        'donor_confirmed_at' => 'datetime',
        'recipient_confirmed_at' => 'datetime',
    ];

    public function donation(): BelongsTo
    {
        return $this->belongsTo(
            Donation::class,
            'donation_id',
            'donation_id'
        );
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(
            DonationRequest::class,
            'request_id',
            'request_id'
        );
    }

    public function messages(): HasMany
    {
        return $this->hasMany(
            Message::class,
            'match_id',
            'match_id'
        );
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(
            Receipt::class,
            'match_id',
            'match_id'
        );
    }
}
