<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $primaryKey = 'notification_id';

    protected $fillable = ['user_id', 'message', 'date_sent', 'read_status'];

    protected $casts = ['date_sent' => 'datetime', 'read_status' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
}
