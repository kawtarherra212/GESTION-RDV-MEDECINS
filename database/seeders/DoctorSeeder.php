<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Specialty;

class DoctorSeeder extends Seeder
{
    
    public function run(): void
    {
        $doctorUser1 = User::where('email', 'doctor1@test.com')->first();
        $doctorUser2 = User::where('email', 'doctor2@test.com')->first();

        $cardio = Specialty::where('name', 'Cardiologie')->first();
        $derma  = Specialty::where('name', 'Dermatologie')->first();

        Doctor::create([
            'user_id' => $doctorUser1->id,
            'specialty_id' => $cardio->id,
            'clinic_name' => 'Clinique Al Amal',
            'city' => 'Casablanca',
            'phone' => '0612345678',
        ]);

        Doctor::create([
            'user_id' => $doctorUser2->id,
            'specialty_id' => $derma->id,
            'clinic_name' => 'Clinique Santé Plus',
            'city' => 'Rabat',
            'phone' => '0698765432',
        ]);
    }
}
