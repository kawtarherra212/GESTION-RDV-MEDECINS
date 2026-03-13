<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    
    use HasFactory, Notifiable;

   
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', 
    ];

    /**
     * Fields li khas-hom ytb9aw mkhbyin f JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

  
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relation: user doctor wa7ed
     */
    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    /**
     * Relation: user (patient) 3ndo bzaf rdv
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    /**
     * Vérifie wach user patient
     */
    public function isPatient()
    {
        return $this->role === 'patient';
    }

    /**
     * Vérifie wach user doctor
     */
    public function isDoctor()
    {
        return $this->role === 'doctor';
    }
}
