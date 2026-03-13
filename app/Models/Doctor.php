<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'specialty_id',
        'clinic_name',     
        'address',        
        'city',            
        'phone',
        'bio',
        'is_available'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function slots() 
    {
        return $this->hasMany(Slot::class);
    }
}
