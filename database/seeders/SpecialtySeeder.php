<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Specialty;

class SpecialtySeeder extends Seeder
{
   
    public function run(): void
    {
        $specialties = [
            ['name' => 'Cardiologie', 'description' => 'Maladies du cœur'],
            ['name' => 'Dermatologie', 'description' => 'Maladies de la peau'],
            ['name' => 'Pédiatrie', 'description' => 'Médecine des enfants'],
            ['name' => 'Dentisterie', 'description' => 'Soins dentaires'],
        ];

        foreach ($specialties as $specialty) {
            Specialty::create($specialty);
        }
    }
}
