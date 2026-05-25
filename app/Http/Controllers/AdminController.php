<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->hasRole('admin')) {
                abort(403, 'Unauthorized access.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $totalUsers = User::count();
        $totalDoctors = Doctor::count();
        $totalPatients = Patient::count();
        $activeDoctors = Doctor::whereHas('user', fn($q) => $q->where('is_active', true))->count();
        $activePatients = Patient::whereHas('user', fn($q) => $q->where('is_active', true))->count();
        $totalAppointments = Appointment::count();
        $todayAppointments = Appointment::whereDate('appointment_date', today())->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();

        $totalRevenue = Billing::where('status', 'paid')->sum('total_amount');
        $pendingRevenue = Billing::where('status', 'unpaid')->sum('total_amount');
        $totalBills = Billing::count();
        $paidBills = Billing::where('status', 'paid')->count();

        $totalDepartments = Department::count();
        $recentUsers = User::latest()->take(5)->get();
        $recentAppointments = Appointment::with(['patient.user', 'doctor.user'])->latest()->take(5)->get();

        $appointmentsByDepartment = Department::withCount('appointments')->get();

        $monthlyRevenue = Billing::where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
            ->groupBy('month')
            ->pluck('total', 'month');

        return view('admin.dashboard', compact(
            'totalUsers', 'totalDoctors', 'totalPatients',
            'activeDoctors', 'activePatients',
            'totalAppointments', 'todayAppointments',
            'pendingAppointments', 'completedAppointments', 'cancelledAppointments',
            'totalRevenue', 'pendingRevenue', 'totalBills', 'paidBills',
            'totalDepartments', 'recentUsers', 'recentAppointments',
            'appointmentsByDepartment', 'monthlyRevenue'
        ));
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $isActive = $request->status === 'active';
            $query->where('is_active', $isActive);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        $departments = Department::where('is_active', true)->get();
        return view('admin.users.create', compact('departments'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,doctor,patient,receptionist,nurse',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->role === 'doctor') {
            $request->validate([
                'specialization' => 'required|string|max:255',
                'license_number' => 'required|string|max:255|unique:doctors,license_number',
                'department_id' => 'required|exists:departments,id',
                'consultation_fee' => 'required|numeric|min:0',
            ]);

            Doctor::create([
                'user_id' => $user->id,
                'specialization' => $request->specialization,
                'license_number' => $request->license_number,
                'department_id' => $request->department_id,
                'consultation_fee' => $request->consultation_fee,
                'is_available' => true,
                'qualifications' => $request->qualifications ? [$request->qualifications] : [],
                'available_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'available_time_slots' => ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00'],
                'experience' => $request->experience ?? 0,
            ]);
        } elseif ($request->role === 'patient') {
            Patient::create([
                'user_id' => $user->id,
                'blood_group' => $request->blood_group,
                'allergies' => $request->allergies ? explode(',', $request->allergies) : [],
                'chronic_conditions' => $request->chronic_conditions ? explode(',', $request->chronic_conditions) : [],
                'emergency_contact' => ['name' => '', 'phone' => '', 'relation' => ''],
            ]);
        }

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function showUser($id)
    {
        $user = User::with(['doctor.department', 'patient'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function editUser($id)
    {
        $user = User::with(['doctor.department', 'patient'])->findOrFail($id);
        $departments = Department::where('is_active', true)->get();
        return view('admin.users.edit', compact('user', 'departments'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,doctor,patient,receptionist,nurse',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = $request->only(['name', 'email', 'role', 'phone', 'gender', 'date_of_birth', 'address']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        if ($user->role === 'doctor' && $user->doctor) {
            $request->validate([
                'specialization' => 'nullable|string|max:255',
                'license_number' => 'nullable|string|max:255|unique:doctors,license_number,' . $user->doctor->id,
                'department_id' => 'nullable|exists:departments,id',
                'consultation_fee' => 'nullable|numeric|min:0',
                'experience' => 'nullable|integer|min:0',
                'is_available' => 'boolean',
            ]);

            $user->doctor->update($request->only([
                'specialization', 'license_number', 'department_id',
                'consultation_fee', 'experience', 'is_available'
            ]));
        } elseif ($user->role === 'patient' && $user->patient) {
            $user->patient->update($request->only(['blood_group']));
        }

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function deactivateUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "User {$status} successfully.");
    }

    public function toggleStatus(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        if ($user->id === auth()->id()) {
            return response()->json(['error' => 'Cannot toggle your own status.'], 403);
        }

        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $user->is_active,
            'message' => "User {$user->name} " . ($user->is_active ? 'activated' : 'deactivated') . ".",
        ]);
    }

    public function revenueReport(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = Billing::query();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $billings = $query->with(['patient.user', 'appointment'])->latest()->paginate(10);

        $totalRevenue = (clone $query)->where('status', 'paid')->sum('total_amount');
        $totalPending = (clone $query)->where('status', 'unpaid')->sum('total_amount');
        $totalBills = (clone $query)->count();
        $paidBills = (clone $query)->where('status', 'paid')->count();
        $unpaidBills = (clone $query)->where('status', 'unpaid')->count();
        $partialPaid = (clone $query)->where('status', 'partial')->count();

        return view('admin.reports.revenue', compact(
            'billings', 'totalRevenue', 'totalPending', 'totalBills',
            'paidBills', 'unpaidBills', 'partialPaid'
        ));
    }

    public function appointmentReport(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'nullable|in:pending,confirmed,completed,cancelled,no_show',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $query = Appointment::with(['patient.user', 'doctor.user', 'department']);

        if ($request->filled('start_date')) {
            $query->whereDate('appointment_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('appointment_date', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $appointments = $query->latest('appointment_date')->paginate(10);

        $totalAppointments = (clone $query)->count();
        $totalByStatus = (clone $query)->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $departments = Department::where('is_active', true)->get();

        return view('admin.reports.appointments', compact(
            'appointments', 'totalAppointments', 'totalByStatus', 'departments'
        ));
    }
}
