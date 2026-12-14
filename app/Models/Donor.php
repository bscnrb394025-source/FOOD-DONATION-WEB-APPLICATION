<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    protected $primaryKey = 'donor_id';

    protected $fillable = ['user_id', 'donor_type'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'donor_id', 'donor_id');
    }
}