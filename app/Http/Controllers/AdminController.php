<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'patients' => User::where('role', 'patient')->count(),
            'doctors' => Doctor::count(),
            'appointments' => Appointment::count(),
            'specialties' => Specialty::count(),
        ];

        $recent_appointments = Appointment::with(['doctor.user', 'patient'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_appointments'));
    }

    // --- Specialties Management ---
    public function indexSpecialties()
    {
        $specialties = Specialty::all();
        return view('admin.specialties.index', compact('specialties'));
    }

    public function storeSpecialty(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:specialties']);
        Specialty::create(['name' => $request->name]);
        return back()->with('success', 'Spécialité ajoutée.');
    }

    public function destroySpecialty(Specialty $specialty)
    {
        $specialty->delete();
        return back()->with('success', 'Spécialité supprimée.');
    }

    // --- Doctors Management ---
    public function indexDoctors()
    {
        $doctors = Doctor::with('user', 'specialty')->get();
        return view('admin.doctors.index', compact('doctors'));
    }

    public function createDoctor()
    {
        $specialties = Specialty::all();
        return view('admin.doctors.create', compact('specialties'));
    }

    public function storeDoctor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'specialty_id' => 'required|exists:specialties,id',
            'phone' => 'required',
            'clinic_name' => 'required',
            'city' => 'required',
            'address' => 'nullable|string',
        ]);

        // Create User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'doctor',
        ]);

        // Create Doctor Profile
        Doctor::create([
            'user_id' => $user->id,
            'specialty_id' => $request->specialty_id,
            'phone' => $request->phone,
            'clinic_name' => $request->clinic_name,
            'address' => $request->address,
            'city' => $request->city,
            'bio' => $request->bio,
        ]);

        return redirect()->route('admin.doctors.index')->with('success', 'Médecin créé avec succès.');
    }

    public function destroyDoctor(Doctor $doctor)
    {
        $doctor->user->delete(); 
        $doctor->delete();
        return back()->with('success', 'Médecin supprimé.');
    }

    // --- Patients Management ---
    public function indexPatients()
    {
        $patients = User::where('role', 'patient')->orderBy('created_at', 'desc')->get();
        return view('admin.patients.index', compact('patients'));
    }

    // --- Appointments Management ---
    public function indexAppointments()
    {
        $appointments = Appointment::with(['doctor.user', 'patient', 'slot'])->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.appointments.index', compact('appointments'));
    }
    
}
