<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::where('user_id', auth()->id())->get();

        return Inertia::render('Appointments/Index', [
            'appointments' => $appointments
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'required',
            'appointment_date' => 'required|date',
            'doctor' => 'required',
        ]);

        Appointment::create([
            'user_id' => auth()->id(),
            'patient_name' => $request->patient_name,
            'appointment_date' => $request->appointment_date,
            'doctor' => $request->doctor,
        ]);

        return redirect()->route('appointments.index');
    }
}
