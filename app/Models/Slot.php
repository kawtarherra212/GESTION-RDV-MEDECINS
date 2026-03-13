<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
     protected $fillable = [
        'doctor_id',
        'date',
        'start_time',
        'end_time',
        'is_available'
    ];
     public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    
    public function appointment() // Relation 1:1
    {
        return $this->hasOne(Appointment::class);
    }
    
    // Vérifier si le slot est passé
    public function isPast()
    {
        return now()->greaterThan(
            \Carbon\Carbon::parse($this->date . ' ' . $this->end_time)
        );
    }
    
    // Vérifier si le slot est réservé
    public function isReserved()
    {
        return !is_null($this->appointment);
    }
}
