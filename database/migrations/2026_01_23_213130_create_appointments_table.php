<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')
                  ->constrained('doctors')
                  ->onDelete('cascade'); 

            $table->foreignId('patient_id')
                   ->constrained('users')
                   ->onDelete('cascade');

            $table->foreignId('slot_id')
                   ->constrained('slots')
                   ->onDelete('cascade');

           

            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])
                  ->default('pending');
            $table->text('cancellation_reason')->nullable(); 
            $table->string('cancelled_by')->nullable(); 
            $table->softDeletes(); 

            // empêcher double réservation
           // Un slot ne peut être lié qu'à un seul appointment
            $table->unique(['slot_id']);
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
