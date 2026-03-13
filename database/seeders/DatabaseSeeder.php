<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Specialty;
use App\Models\Doctor;
use App\Models\Slot;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
       
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@medicare.com',
            'password' => Hash::make('password'), 
            'role' => 'admin',
        ]);

        
        $specialtiesData = [
            ['name' => 'Cardiologie', 'description' => 'Soins du cœur'],
            ['name' => 'Ophtalmologie', 'description' => 'Soins des yeux'],
            ['name' => 'Dentiste', 'description' => 'Soins dentaires'],
            ['name' => 'Généraliste', 'description' => 'Médecine générale'],
            ['name' => 'Pédiatrie', 'description' => 'Soins des enfants'],
        ];

        $specialties = [];
        foreach ($specialtiesData as $data) {
            $specialties[] = Specialty::create($data);
        }

    
        $doctorNames = ['Dr. House', 'Dr. Strange', 'Dr. Who', 'Dr. Jekyll', 'Dr. Grey'];
        
        foreach ($doctorNames as $index => $name) {

          
            $user = User::create([
                'name' => $name,
                'email' => 'doctor' . ($index + 1) . '@medicare.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
            ]);

            
            $doctor = Doctor::create([
                'user_id' => $user->id,
                'specialty_id' => $specialties[$index % count($specialties)]->id, // attribuer une spécialité
                'phone' => '060000000' . $index,
                'clinic_name' => 'Clinique Médicare ' . ($index + 1),
                'city' => ['Paris', 'Lyon', 'Marseille', 'Toulouse', 'Nice'][$index % 5],
                'bio' => 'Médecin expérimenté avec plus de 10 ans de pratique.',
                'is_available' => true,
            ]);

            
            for ($day = 1; $day <= 5; $day++) {
                $date = Carbon::today()->addDays($day);
                
            
                Slot::create([
                    'doctor_id' => $doctor->id,
                    'date' => $date->format('Y-m-d'),
                    'start_time' => '09:00:00',
                    'end_time' => '10:00:00',
                    'is_available' => true,
                ]);

              
                Slot::create([
                    'doctor_id' => $doctor->id,
                    'date' => $date->format('Y-m-d'),
                    'start_time' => '10:00:00',
                    'end_time' => '11:00:00',
                    'is_available' => true,
                ]);

           
                Slot::create([
                    'doctor_id' => $doctor->id,
                    'date' => $date->format('Y-m-d'),
                    'start_time' => '14:00:00',
                    'end_time' => '15:00:00',
                    'is_available' => true,
                ]);
            }
        }

        $patients = [];
        for ($i = 1; $i <= 3; $i++) {
            $patients[] = User::create([
                'name' => 'Patient ' . $i,
                'email' => 'patient' . $i . '@test.com',
                'password' => Hash::make('password'),
                'role' => 'patient',
            ]);
        }

       
        $doctor1 = Doctor::first();
        $slot1 = $doctor1->slots()->first();
        
        if ($slot1) {
            Appointment::create([
                'patient_id' => $patients[0]->id,
                'doctor_id' => $doctor1->id,
                'slot_id' => $slot1->id,
                'status' => 'confirmed', 
            ]);

            $slot1->update(['is_available' => false]);
        }
    }
}
