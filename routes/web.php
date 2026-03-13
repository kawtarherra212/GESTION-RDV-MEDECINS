<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', [SpecialtyController::class, 'index'])->name('home');

Route::get('/doctor/profile/create', [App\Http\Controllers\DoctorController::class, 'create'])->name('doctor.profile.create');
Route::post('/doctor/profile/store', [App\Http\Controllers\DoctorController::class, 'store'])->name('doctor.profile.store');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Parcours patients communs (accessibles à tout utilisateur authentifié, mais généralement destinés aux patients)
    Route::get('/specialties/{id}/doctors', [App\Http\Controllers\DoctorController::class, 'bySpecialty'])->name('specialties.doctors');
    Route::get('/doctors/{id}/slots', [App\Http\Controllers\DoctorController::class, 'slots'])->name('doctors.slots');
});

// Patient Routes
Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\PatientController::class, 'dashboard'])->name('dashboard');
    Route::post('/appointments', [App\Http\Controllers\AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}/cancel', [App\Http\Controllers\AppointmentController::class, 'cancel'])->name('appointments.cancel');
});

// Doctor Routes
Route::middleware(['auth', 'role:doctor'])->group(function () {
    Route::get('/doctor/dashboard', [App\Http\Controllers\DoctorController::class, 'dashboard'])->name('doctor.dashboard');
    Route::patch('/doctor/profile', [App\Http\Controllers\DoctorController::class, 'updateProfile'])->name('doctor.profile.update');
    Route::post('/doctor/slots', [App\Http\Controllers\DoctorController::class, 'storeSlot'])->name('doctor.slots.store');
    Route::delete('/doctor/slots/{slot}', [App\Http\Controllers\DoctorController::class, 'destroySlot'])->name('doctor.slots.destroy');
    Route::patch('/doctor/appointments/{appointment}', [App\Http\Controllers\DoctorController::class, 'updateAppointment'])->name('doctor.appointments.update');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Specialties
    Route::get('/admin/specialties', [App\Http\Controllers\AdminController::class, 'indexSpecialties'])->name('admin.specialties.index');
    Route::post('/admin/specialties', [App\Http\Controllers\AdminController::class, 'storeSpecialty'])->name('admin.specialties.store');
    Route::delete('/admin/specialties/{specialty}', [App\Http\Controllers\AdminController::class, 'destroySpecialty'])->name('admin.specialties.destroy');

    // Doctors
    Route::get('/admin/doctors', [App\Http\Controllers\AdminController::class, 'indexDoctors'])->name('admin.doctors.index');
    Route::get('/admin/doctors/create', [App\Http\Controllers\AdminController::class, 'createDoctor'])->name('admin.doctors.create');
    Route::post('/admin/doctors', [App\Http\Controllers\AdminController::class, 'storeDoctor'])->name('admin.doctors.store');
    Route::delete('/admin/doctors/{doctor}', [App\Http\Controllers\AdminController::class, 'destroyDoctor'])->name('admin.doctors.destroy');

    // Patients
    Route::get('/admin/patients', [App\Http\Controllers\AdminController::class, 'indexPatients'])->name('admin.patients.index');

    // Appointments
    Route::get('/admin/appointments', [App\Http\Controllers\AdminController::class, 'indexAppointments'])->name('admin.appointments.index');
});

require __DIR__.'/auth.php';
