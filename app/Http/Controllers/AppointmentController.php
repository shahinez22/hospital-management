<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Appointment::with(['patient.user', 'doctor.user', 'department']);

        if ($user->role === 'doctor') {
            $doctor = $user->doctor;
            $query->where('doctor_id', $doctor->id);
        } elseif ($user->role === 'patient') {
            $patient = $user->patient;
            $query->where('patient_id', $patient->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $query->where('appointment_date', $request->date);
        }
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $appointments = $query->latest()->paginate(10);
        $doctors = Doctor::with('user')->get();
        $departments = Department::where('is_active', true)->get();
        $statuses = ['pending', 'confirmed', 'cancelled', 'completed', 'no-show'];

        return view('appointments.index', compact('appointments', 'doctors', 'departments', 'statuses'));
    }

    public function today()
    {
        $user = Auth::user();
        $query = Appointment::with(['patient.user', 'doctor.user', 'department'])
            ->where('appointment_date', now()->toDateString());

        if ($user->role === 'doctor') {
            $query->where('doctor_id', $user->doctor->id);
        } elseif ($user->role === 'patient') {
            $query->where('patient_id', $user->patient->id);
        }

        $appointments = $query->orderBy('appointment_time')->paginate(10);
        return view('appointments.today', compact('appointments'));
    }

    public function show($id)
    {
        $appointment = Appointment::with(['patient.user', 'doctor.user', 'department', 'prescription', 'billing'])->findOrFail($id);
        return view('appointments.show', compact('appointment'));
    }

    public function create()
    {
        $patients = Patient::with('user')->get();
        $doctors = Doctor::with('user', 'department')->where('is_available', true)->get();
        $departments = Department::where('is_active', true)->get();
        return view('appointments.create', compact('patients', 'doctors', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'department_id' => 'nullable|exists:departments,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'type' => 'required|in:in-person,video,phone',
            'reason' => 'required|string|max:500',
            'symptoms' => 'nullable|string',
            'is_emergency' => 'boolean',
        ]);

        $appointment = Appointment::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'department_id' => $request->department_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'type' => $request->type,
            'reason' => $request->reason,
            'symptoms' => $request->symptoms ? explode(',', $request->symptoms) : [],
            'is_emergency' => $request->boolean('is_emergency'),
            'status' => 'pending',
            'queue_number' => Appointment::where('appointment_date', $request->appointment_date)->count() + 1,
        ]);

        return redirect()->route('appointments.show', $appointment->id)->with('success', 'Appointment created successfully.');
    }

    public function edit($id)
    {
        $appointment = Appointment::findOrFail($id);
        $patients = Patient::with('user')->get();
        $doctors = Doctor::with('user', 'department')->where('is_available', true)->get();
        $departments = Department::where('is_active', true)->get();
        return view('appointments.edit', compact('appointment', 'patients', 'doctors', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'department_id' => 'nullable|exists:departments,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'type' => 'required|in:in-person,video,phone',
            'reason' => 'required|string|max:500',
            'status' => 'required|in:pending,confirmed,cancelled,completed,no-show',
            'symptoms' => 'nullable|string',
            'notes' => 'nullable|string',
            'cancellation_reason' => 'nullable|string',
        ]);

        $appointment->update([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'department_id' => $request->department_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'type' => $request->type,
            'reason' => $request->reason,
            'status' => $request->status,
            'symptoms' => $request->symptoms ? explode(',', $request->symptoms) : [],
            'notes' => $request->notes,
            'cancellation_reason' => $request->cancellation_reason,
        ]);

        return redirect()->route('appointments.show', $id)->with('success', 'Appointment updated successfully.');
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully.');
    }
}
