<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\MedicalRecord;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user->hasRole('doctor')) {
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
        $doctor = Auth::user()->doctor;

        $totalAppointments = $doctor->appointments()->count();
        $todayAppointments = $doctor->appointments()->whereDate('appointment_date', today())->count();
        $pendingAppointments = $doctor->appointments()->where('status', 'pending')->count();
        $confirmedAppointments = $doctor->appointments()->where('status', 'confirmed')->count();
        $completedAppointments = $doctor->appointments()->where('status', 'completed')->count();
        $cancelledAppointments = $doctor->appointments()->where('status', 'cancelled')->count();

        $totalPatients = $doctor->appointments()->distinct('patient_id')->count('patient_id');
        $totalPrescriptions = $doctor->prescriptions()->count();
        $totalMedicalRecords = $doctor->medicalRecords()->count();

        $todayAppointmentsList = $doctor->appointments()
            ->with(['patient.user', 'department'])
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->get();

        $upcomingAppointments = $doctor->appointments()
            ->with(['patient.user', 'department'])
            ->whereDate('appointment_date', '>', today())
            ->whereIn('status', ['confirmed', 'pending'])
            ->latest('appointment_date')
            ->take(5)
            ->get();

        $recentPatients = Patient::whereIn('id', function ($query) use ($doctor) {
            $query->select('patient_id')
                ->from('appointments')
                ->where('doctor_id', $doctor->id)
                ->distinct();
        })->with('user')->latest()->take(5)->get();

        $monthlyAppointments = $doctor->appointments()
            ->whereYear('appointment_date', now()->year)
            ->selectRaw('MONTH(appointment_date) as month, COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        return view('doctor.dashboard', compact(
            'doctor', 'totalAppointments', 'todayAppointments',
            'pendingAppointments', 'confirmedAppointments',
            'completedAppointments', 'cancelledAppointments',
            'totalPatients', 'totalPrescriptions', 'totalMedicalRecords',
            'todayAppointmentsList', 'upcomingAppointments',
            'recentPatients', 'monthlyAppointments'
        ));
    }

    public function profile()
    {
        $doctor = Auth::user()->doctor->load(['user', 'department']);
        return view('doctor.profile', compact('doctor'));
    }

    public function updateProfile(Request $request)
    {
        $doctor = Auth::user()->doctor;

        $request->validate([
            'specialization' => 'nullable|string|max:255',
            'consultation_fee' => 'nullable|numeric|min:0',
            'bio' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'experience' => 'nullable|integer|min:0',
            'available_days' => 'nullable|array',
            'available_days.*' => 'string',
            'available_time_slots' => 'nullable|array',
            'available_time_slots.*' => 'string',
            'max_patients_per_day' => 'nullable|integer|min:1',
            'is_available' => 'boolean',
            'languages' => 'nullable|string',
        ]);

        $data = $request->only([
            'specialization', 'consultation_fee', 'bio',
            'experience', 'max_patients_per_day', 'is_available'
        ]);

        if ($request->filled('qualifications')) {
            $data['qualifications'] = explode(',', $request->qualifications);
        }

        if ($request->has('available_days')) {
            $data['available_days'] = $request->available_days;
        }

        if ($request->has('available_time_slots')) {
            $data['available_time_slots'] = $request->available_time_slots;
        }

        if ($request->filled('languages')) {
            $data['languages'] = explode(',', $request->languages);
        }

        $doctor->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function stats()
    {
        $doctor = Auth::user()->doctor;

        $totalAppointments = $doctor->appointments()->count();
        $thisMonthAppointments = $doctor->appointments()
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->count();

        $statusBreakdown = $doctor->appointments()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $appointmentsByDay = $doctor->appointments()
            ->whereDate('appointment_date', '>=', now()->subDays(30))
            ->selectRaw('DATE(appointment_date) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $totalPatients = $doctor->appointments()->distinct('patient_id')->count('patient_id');
        $newPatientsThisMonth = $doctor->appointments()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->distinct('patient_id')
            ->count('patient_id');

        $totalPrescriptions = $doctor->prescriptions()->count();
        $totalMedicalRecords = $doctor->medicalRecords()->count();

        $averageRating = $doctor->rating;
        $totalReviews = $doctor->total_reviews;

        return view('doctor.stats', compact(
            'doctor', 'totalAppointments', 'thisMonthAppointments',
            'statusBreakdown', 'appointmentsByDay',
            'totalPatients', 'newPatientsThisMonth',
            'totalPrescriptions', 'totalMedicalRecords',
            'averageRating', 'totalReviews'
        ));
    }

    public function appointments(Request $request)
    {
        $doctor = Auth::user()->doctor;
        $query = $doctor->appointments()->with(['patient.user', 'department']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $appointments = $query->latest('appointment_date')->paginate(10);

        return view('doctor.appointments', compact('appointments'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $doctor = Auth::user()->doctor;
        $appointment = $doctor->appointments()->findOrFail($id);

        $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled,no_show',
            'cancellation_reason' => 'required_if:status,cancelled|nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

        $data = ['status' => $request->status];
        if ($request->filled('cancellation_reason')) {
            $data['cancellation_reason'] = $request->cancellation_reason;
        }
        if ($request->filled('notes')) {
            $data['notes'] = $request->notes;
        }

        $appointment->update($data);

        return back()->with('success', 'Appointment status updated to ' . $request->status . '.');
    }

    public function patients(Request $request)
    {
        $doctor = Auth::user()->doctor;

        $patientIds = $doctor->appointments()
            ->distinct()
            ->pluck('patient_id');

        $query = Patient::with('user')->whereIn('id', $patientIds);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $patients = $query->latest()->paginate(10);

        return view('doctor.patients.index', compact('patients'));
    }

    public function showPatient($id)
    {
        $doctor = Auth::user()->doctor;

        $patient = Patient::with('user')->findOrFail($id);

        $hasAppointment = $doctor->appointments()
            ->where('patient_id', $patient->id)
            ->exists();

        if (!$hasAppointment) {
            abort(403, 'You can only view your own patients.');
        }

        $appointments = $doctor->appointments()
            ->where('patient_id', $patient->id)
            ->with('department')
            ->latest('appointment_date')
            ->get();

        $prescriptions = $doctor->prescriptions()
            ->where('patient_id', $patient->id)
            ->latest()
            ->get();

        $medicalRecords = $doctor->medicalRecords()
            ->where('patient_id', $patient->id)
            ->latest()
            ->get();

        return view('doctor.patients.show', compact('patient', 'appointments', 'prescriptions', 'medicalRecords'));
    }

    public function createPrescription()
    {
        $doctor = Auth::user()->doctor;

        $patients = Patient::whereIn('id', function ($query) use ($doctor) {
            $query->select('patient_id')
                ->from('appointments')
                ->where('doctor_id', $doctor->id)
                ->distinct();
        })->with('user')->get();

        $appointments = $doctor->appointments()
            ->with('patient.user')
            ->whereIn('status', ['completed', 'confirmed'])
            ->doesntHave('prescription')
            ->latest('appointment_date')
            ->get();

        return view('doctor.prescriptions.create', compact('patients', 'appointments'));
    }

    public function storePrescription(Request $request)
    {
        $doctor = Auth::user()->doctor;

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'diagnosis' => 'required|string',
            'medicines' => 'required|array',
            'medicines.*.name' => 'required|string',
            'medicines.*.dosage' => 'required|string',
            'medicines.*.frequency' => 'required|string',
            'medicines.*.duration' => 'required|string',
            'tests' => 'nullable|array',
            'tests.*' => 'string',
            'notes' => 'nullable|string',
            'follow_up_date' => 'nullable|date|after:today',
        ]);

        $patient = Patient::findOrFail($request->patient_id);

        $hasRelationship = $doctor->appointments()
            ->where('patient_id', $patient->id)
            ->exists();

        if (!$hasRelationship) {
            return back()->with('error', 'You can only prescribe to your own patients.');
        }

        $data = $request->only([
            'patient_id', 'appointment_id', 'diagnosis',
            'notes', 'follow_up_date'
        ]);
        $data['doctor_id'] = $doctor->id;
        $data['medicines'] = $request->medicines;
        $data['tests'] = $request->tests ?? [];
        $data['is_active'] = true;

        $prescription = Prescription::create($data);

        if ($request->filled('appointment_id')) {
            $appointment = Appointment::find($request->appointment_id);
            if ($appointment) {
                $appointment->update(['status' => 'completed']);
            }
        }

        return redirect()->route('doctor.prescriptions')
            ->with('success', 'Prescription created successfully.');
    }

    public function prescriptions(Request $request)
    {
        $doctor = Auth::user()->doctor;
        $query = $doctor->prescriptions()->with(['patient.user', 'appointment']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $prescriptions = $query->latest()->paginate(10);

        return view('doctor.prescriptions.index', compact('prescriptions'));
    }

    public function patientPrescriptions($patientId)
    {
        $doctor = Auth::user()->doctor;

        $patient = Patient::with('user')->findOrFail($patientId);

        $prescriptions = $doctor->prescriptions()
            ->where('patient_id', $patient->id)
            ->with('appointment')
            ->latest()
            ->paginate(10);

        return view('doctor.prescriptions.create', compact('prescriptions', 'patient'));
    }

    public function createMedicalRecord()
    {
        $doctor = Auth::user()->doctor;

        $patients = Patient::whereIn('id', function ($query) use ($doctor) {
            $query->select('patient_id')
                ->from('appointments')
                ->where('doctor_id', $doctor->id)
                ->distinct();
        })->with('user')->get();

        return view('doctor.medical-records.create', compact('patients'));
    }

    public function storeMedicalRecord(Request $request)
    {
        $doctor = Auth::user()->doctor;

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'type' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'string',
            'is_confidential' => 'boolean',
            'hospital' => 'nullable|string|max:255',
        ]);

        $patient = Patient::findOrFail($request->patient_id);

        $hasRelationship = $doctor->appointments()
            ->where('patient_id', $patient->id)
            ->exists();

        if (!$hasRelationship) {
            return back()->with('error', 'You can only create records for your own patients.');
        }

        $data = $request->only([
            'patient_id', 'type', 'title', 'description',
            'diagnosis', 'treatment', 'is_confidential', 'hospital'
        ]);
        $data['doctor_id'] = $doctor->id;
        $data['attachments'] = $request->attachments ?? [];

        MedicalRecord::create($data);

        return redirect()->route('doctor.medical-records')
            ->with('success', 'Medical record created successfully.');
    }

    public function medicalRecords(Request $request)
    {
        $doctor = Auth::user()->doctor;
        $query = $doctor->medicalRecords()->with(['patient.user']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('diagnosis', 'like', "%{$search}%")
                  ->orWhereHas('patient.user', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $medicalRecords = $query->latest()->paginate(10);

        return view('doctor.medical-records.index', compact('medicalRecords'));
    }

    public function patientMedicalRecords($patientId)
    {
        $doctor = Auth::user()->doctor;

        $patient = Patient::with('user')->findOrFail($patientId);

        $medicalRecords = $doctor->medicalRecords()
            ->where('patient_id', $patient->id)
            ->latest()
            ->paginate(10);

        return view('doctor.medical-records.patient', compact('medicalRecords', 'patient'));
    }
}
