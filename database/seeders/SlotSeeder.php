<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\Slot;
use Carbon\Carbon; //controle facilement de l'heure et de la date


class SlotSeeder extends Seeder
{
   
    public function run(): void
    {
        $doctors = Doctor::all(); 

        foreach ($doctors as $doctor) {
            for ($i = 1; $i <= 3; $i++) { 
                Slot::create([
                    'doctor_id' => $doctor->id,
                    'date' => Carbon::now()->addDays($i)->toDateString(),
                    'start_time' => '09:00:00',
                    'end_time' => '09:30:00',
                ]);

                Slot::create([
                    'doctor_id' => $doctor->id,
                    'date' => Carbon::now()->addDays($i)->toDateString(),
                    'start_time' => '10:00:00',
                    'end_time' => '10:30:00',
                ]);
            }
        }
    }
}
