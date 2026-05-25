<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Your account has been deactivated. Contact admin.'])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));

        $user->update(['last_login_at' => now()]);

        $redirect = match ($user->role) {
            'admin' => route('admin.dashboard'),
            'doctor' => route('doctor.dashboard'),
            'patient' => route('patient.dashboard'),
            'receptionist' => route('appointments.index'),
            'nurse' => route('appointments.index'),
            default => route('dashboard'),
        };

        return redirect()->intended($redirect)->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function showRegisterForm()
    {
        $departments = Department::where('is_active', true)->get();
        return view('auth.register', compact('departments'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'role' => 'required|in:patient,doctor',
            'specialization' => 'required_if:role,doctor|string|max:255',
            'license_number' => 'required_if:role,doctor|string|max:255|unique:doctors,license_number',
            'department_id' => 'required_if:role,doctor|exists:departments,id',
            'consultation_fee' => 'required_if:role,doctor|numeric|min:0',
            'blood_group' => 'required_if:role,patient|nullable|string|max:5',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
            'role' => $request->role,
            'is_active' => true,
        ]);

        if ($request->role === 'doctor') {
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

        Auth::login($user);

        $redirect = $user->role === 'doctor' ? route('doctor.dashboard') : route('patient.dashboard');

        return redirect($redirect)->with('success', 'Account created successfully!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logged out successfully.');
    }

    public function profile()
    {
        $user = Auth::user();

        if ($user->role === 'doctor') {
            $user->load('doctor.department');
        } elseif ($user->role === 'patient') {
            $user->load('patient');
        }

        return view('profile.show', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($request->only(['name', 'phone', 'gender', 'date_of_birth', 'address']));

        if ($user->role === 'doctor' && $user->doctor) {
            $request->validate([
                'specialization' => 'nullable|string|max:255',
                'consultation_fee' => 'nullable|numeric|min:0',
                'bio' => 'nullable|string',
            ]);
            $user->doctor->update($request->only(['specialization', 'consultation_fee', 'bio']));
        }

        if ($user->role === 'patient' && $user->patient) {
            $request->validate([
                'blood_group' => 'nullable|string|max:5',
                'height' => 'nullable|numeric|min:0',
                'weight' => 'nullable|numeric|min:0',
            ]);
            $user->patient->update($request->only(['blood_group', 'height', 'weight']));
        }

        return back()->with('success', 'Profile updated successfully.');
    }
}
