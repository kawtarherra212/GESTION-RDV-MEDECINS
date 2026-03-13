<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
     protected $fillable = [
        'appointment_id',
        'type',
        'recipient_email',
        'status',
        'sent_at'
    ];
     protected $casts = [
        'sent_at' => 'datetime',
    ];
    
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
