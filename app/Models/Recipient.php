<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    protected $fillable = ['user_id', 'organisation_name', 'need_category'];
    public function user() { return $this->belongsTo(User::class); }
    public function requests() { return $this->hasMany(DonationRequest::class); }
}
