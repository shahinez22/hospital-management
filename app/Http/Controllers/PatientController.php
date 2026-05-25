<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Prescription;
use App\Models\MedicalRecord;
use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user->hasRole('patient')) {
                abort(403, 'Unauthorized access.');
            }
            if (!$user->is_active) {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Your account has been deactivated.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $patient = Auth::user()->patient;

        $totalAppointments = $patient->appointments()->count();
        $upcomingAppointments = $patient->appointments()
            ->where('appointment_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();
        $completedAppointments = $patient->appointments()->where('status', 'completed')->count();
        $cancelledAppointments = $patient->appointments()->where('status', 'cancelled')->count();

        $totalPrescriptions = $patient->prescriptions()->count();
        $totalMedicalRecords = $patient->medicalRecords()->count();

        $totalBills = $patient->billings()->count();
        $pendingBills = $patient->billings()->whereIn('status', ['unpaid', 'partial'])->count();
        $totalDue = $patient->billings()->whereIn('status', ['unpaid', 'partial'])->sum('due_amount');

        $nextAppointment = $patient->appointments()
            ->with(['doctor.user', 'department'])
            ->whereDate('appointment_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->first();

        $recentAppointments = $patient->appointments()
            ->with(['doctor.user', 'department'])
            ->latest('appointment_date')
            ->take(5)
            ->get();

        $recentPrescriptions = $patient->prescriptions()
            ->with('doctor.user')
            ->latest()
            ->take(3)
            ->get();

        return view('patient.dashboard', compact(
            'patient', 'totalAppointments', 'upcomingAppointments',
            'completedAppointments', 'cancelledAppointments',
            'totalPrescriptions', 'totalMedicalRecords',
            'totalBills', 'pendingBills', 'totalDue',
            'nextAppointment', 'recentAppointments', 'recentPrescriptions'
        ));
    }

    public function profile()
    {
        $patient = Auth::user()->patient->load('user');
        return view('patient.profile', compact('patient'));
    }

    public function updateProfile(Request $request)
    {
        $patient = Auth::user()->patient;

        $request->validate([
            'blood_group' => 'nullable|string|max:5',
            'allergies' => 'nullable|string',
            'chronic_conditions' => 'nullable|string',
            'medications' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relation' => 'nullable|string|max:100',
            'insurance_provider' => 'nullable|string|max:255',
            'insurance_number' => 'nullable|string|max:255',
            'height' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
        ]);

        $data = $request->only([
            'blood_group', 'insurance_provider', 'insurance_number',
            'height', 'weight',
        ]);

        if ($request->filled('allergies')) {
            $data['allergies'] = explode(',', $request->allergies);
        }
        if ($request->filled('chronic_conditions')) {
            $data['chronic_conditions'] = explode(',', $request->chronic_conditions);
        }
        if ($request->filled('medications')) {
            $data['medications'] = explode(',', $request->medications);
        }

        $emergencyContact = $patient->emergency_contact ?? [];
        if ($request->filled('emergency_contact_name')) {
            $emergencyContact['name'] = $request->emergency_contact_name;
        }
        if ($request->filled('emergency_contact_phone')) {
            $emergencyContact['phone'] = $request->emergency_contact_phone;
        }
        if ($request->filled('emergency_contact_relation')) {
            $emergencyContact['relation'] = $request->emergency_contact_relation;
        }
        $data['emergency_contact'] = $emergencyContact;

        $patient->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function stats()
    {
        $patient = Auth::user()->patient;

        $appointmentsByMonth = $patient->appointments()
            ->whereYear('appointment_date', now()->year)
            ->selectRaw('MONTH(appointment_date) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month');

        $statusBreakdown = $patient->appointments()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $billsByStatus = $patient->billings()
            ->selectRaw('status, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('status')
            ->get();

        $totalSpent = $patient->payments()->sum('amount');
        $totalAppointments = $patient->appointments()->count();
        $totalPrescriptions = $patient->prescriptions()->count();

        return view('patient.stats', compact(
            'patient', 'appointmentsByMonth', 'statusBreakdown',
            'billsByStatus', 'totalSpent', 'totalAppointments', 'totalPrescriptions'
        ));
    }

    public function createAppointment()
    {
        $departments = Department::where('is_active', true)->get();
        $doctors = Doctor::with('user')
            ->whereHas('user', fn($q) => $q->where('is_active', true))
            ->where('is_available', true)
            ->get()
            ->groupBy('department_id');

        return view('patient.create-appointment', compact('departments', 'doctors'));
    }

    public function storeAppointment(Request $request)
    {
        $patient = Auth::user()->patient;

        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'department_id' => 'required|exists:departments,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'type' => 'required|in:checkup,follow_up,emergency,consultation,review',
            'reason' => 'required|string|max:500',
            'symptoms' => 'nullable|string',
            'is_emergency' => 'boolean',
        ]);

        $doctor = Doctor::with('user')->findOrFail($request->doctor_id);

        if (!$doctor->is_available || !$doctor->user->is_active) {
            return back()->with('error', 'This doctor is not available at the moment.');
        }

        $dayOfWeek = Carbon::parse($request->appointment_date)->format('l');
        $availableDays = $doctor->available_days ?? [];
        if (!in_array($dayOfWeek, $availableDays)) {
            return back()->with('error', "Doctor is not available on {$dayOfWeek}.");
        }

        $existing = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->exists();

        if ($existing) {
            return back()->with('error', 'This time slot is already booked.');
        }

        $maxPatients = $doctor->max_patients_per_day ?? 20;
        $todayCount = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $request->appointment_date)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->count();

        if ($todayCount >= $maxPatients) {
            return back()->with('error', 'Doctor has reached maximum patients for this day.');
        }

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $request->doctor_id,
            'department_id' => $request->department_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'type' => $request->type,
            'reason' => $request->reason,
            'symptoms' => $request->symptoms ? explode(',', $request->symptoms) : [],
            'is_emergency' => $request->boolean('is_emergency'),
            'status' => 'pending',
            'queue_number' => $todayCount + 1,
        ]);

        return redirect()->route('patient.appointments')
            ->with('success', "Appointment booked successfully. Queue #{$appointment->queue_number}");
    }

    public function appointments(Request $request)
    {
        $patient = Auth::user()->patient;
        $query = $patient->appointments()->with(['doctor.user', 'department']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        $appointments = $query->latest('appointment_date')->paginate(10);

        return view('patient.appointments', compact('appointments'));
    }

    public function cancelAppointment(Request $request, $id)
    {
        $patient = Auth::user()->patient;

        $appointment = $patient->appointments()->findOrFail($id);

        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This appointment cannot be cancelled.');
        }

        $request->validate([
            'cancellation_reason' => 'nullable|string|max:500',
        ]);

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason ?? 'Cancelled by patient',
        ]);

        return back()->with('success', 'Appointment cancelled successfully.');
    }

    public function medicalHistory(Request $request)
    {
        $patient = Auth::user()->patient;

        $medicalRecords = $patient->medicalRecords()
            ->with('doctor.user')
            ->latest()
            ->paginate(10);

        return view('patient.medical-history', compact('medicalRecords'));
    }

    public function prescriptions(Request $request)
    {
        $patient = Auth::user()->patient;

        $query = $patient->prescriptions()
            ->with(['doctor.user', 'appointment']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('diagnosis', 'like', "%{$search}%");
        }

        $prescriptions = $query->latest()->paginate(10);

        return view('patient.prescriptions', compact('prescriptions'));
    }

    public function bills(Request $request)
    {
        $patient = Auth::user()->patient;

        $query = $patient->billings()->with('appointment');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $billings = $query->latest()->paginate(10);

        $totalPaid = $patient->billings()->where('status', 'paid')->sum('total_amount');
        $totalDue = $patient->billings()->whereIn('status', ['unpaid', 'partial'])->sum('due_amount');

        return view('patient.bills', compact('billings', 'totalPaid', 'totalDue'));
    }

    public function availableDoctors(Request $request)
    {
        $request->validate([
            'department_id' => 'nullable|exists:departments,id',
            'date' => 'nullable|date|after_or_equal:today',
        ]);

        $query = Doctor::with(['user', 'department'])
            ->whereHas('user', fn($q) => $q->where('is_active', true))
            ->where('is_available', true);

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $doctors = $query->latest()->paginate(10);

        $departments = Department::where('is_active', true)->get();

        return view('patient.doctors', compact('doctors', 'departments'));
    }
}
