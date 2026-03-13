<?php

namespace Tests\Feature;

use App\Mail\AppointmentConfirmed;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\Slot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AppointmentConfirmationEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_is_sent_when_doctor_confirms_pending_appointment(): void
    {
        Mail::fake();

        $doctorUser = User::factory()->create([
            'role' => 'doctor',
        ]);

        $patientUser = User::factory()->create([
            'role' => 'patient',
            'email' => 'patient@example.com',
        ]);

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'specialty_id' => Specialty::create(['name' => 'Généraliste'])->id,
            'is_available' => true,
        ]);

        $slot = Slot::create([
            'doctor_id' => $doctor->id,
            'date' => now()->addDay()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '10:30:00',
            'is_available' => false,
        ]);

        $appointment = Appointment::create([
            'patient_id' => $patientUser->id,
            'doctor_id' => $doctor->id,
            'slot_id' => $slot->id,
            'status' => 'pending',
        ]);

        $this->actingAs($doctorUser)
            ->patch(route('doctor.appointments.update', $appointment), [
                'status' => 'confirmed',
            ])
            ->assertSessionHas('success');

        Mail::assertSent(AppointmentConfirmed::class, function ($mail) use ($appointment) {
            return $mail->hasTo($appointment->patient->email);
        });
    }
}
