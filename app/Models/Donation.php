<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donation extends Model
{
    protected $primaryKey = 'donation_id';

    protected $fillable = [
        'donor_id', 'food_type', 'quantity', 'unit', 'description',
        'expiry_date', 'location', 'status', 'date_posted'
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'date_posted' => 'datetime',
    ];

    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id', 'donor_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(
            DonationRequest::class,
            'donation_id',
            'donation_id'
        );
    }

    public function match()
    {
        return $this->hasOne(DonationMatch::class, 'donation_id', 'donation_id');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'pledged')
            ->whereDate('expiry_date', '>=', now()->toDateString());
    }
}