<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

             $table->foreignId('specialty_id')
                   ->constrained('specialties')
                   ->onDelete('cascade');

            $table->string('phone')->nullable();
             $table->string('clinic_name')->nullable();  
            $table->string('address')->nullable();           
            $table->string('city')->nullable(); 
            $table->text('bio')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
