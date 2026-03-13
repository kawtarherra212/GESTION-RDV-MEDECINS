<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
   
    public function run(): void
    {
         // Patients
        User::create([
            'name' => 'Patient One',
            'email' => 'patient1@test.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);

        // Doctors users
        User::create([
            'name' => 'Doctor Ahmed',
            'email' => 'doctor1@test.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        User::create([
            'name' => 'Doctor Sara',
            'email' => 'doctor2@test.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

    }
}
