<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
     use SoftDeletes;//pour ne supprimer pas les rdv remplce par deleted_at
     protected $fillable = [
        'doctor_id',
        'patient_id',
        'slot_id',
        'status',
        'cancellation_reason',
        'cancelled_by',
        
    ];
     protected $casts = [
        'deleted_at' => 'datetime', // Pour soft deletes
    ];
     public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
    
    public function slot() 
    {
        return $this->belongsTo(Slot::class);
    }
    
    public function notifications() 
    {
        return $this->hasMany(Notification::class);
    }
}
