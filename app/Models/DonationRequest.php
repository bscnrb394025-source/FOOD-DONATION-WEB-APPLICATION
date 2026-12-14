<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationRequest extends Model
{
    protected $table = 'requests';

    protected $primaryKey = 'request_id';

    protected $fillable = [
        'recipient_id',
        'donation_id',
        'quantity_needed',
        'urgency_level',
        'status',
        'notes',
    ];

    public function recipient()
    {
        return $this->belongsTo(
            Recipient::class,
            'recipient_id',
            'recipient_id'
        );
    }

    public function donation()
    {
        return $this->belongsTo(
            Donation::class,
            'donation_id',
            'donation_id'
        );
    }

    public function match()
    {
        return $this->hasOne(
            DonationMatch::class,
            'request_id',
            'request_id'
        );
    }
}