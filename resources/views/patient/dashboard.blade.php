@extends('layouts.app')

@section('title', 'Patient Dashboard')

@section('header', 'My Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900">Welcome, {{ Auth::user()->name }}!</h2>
                <p class="mt-1 text-sm text-gray-600">{{ now()->format('l, F j, Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 bg-blue-100 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1 ml-4">
                            <p class="text-sm font-medium text-gray-500 truncate">Total Appointments</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $totalAppointments ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 bg-green-100 rounded-lg">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1 ml-4">
                            <p class="text-sm font-medium text-gray-500 truncate">Upcoming</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $upcomingCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 bg-purple-100 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1 ml-4">
                            <p class="text-sm font-medium text-gray-500 truncate">Prescriptions</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $prescriptionsCount ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 bg-yellow-100 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1 ml-4">
                            <p class="text-sm font-medium text-gray-500 truncate">Pending Bills</p>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $pendingBills ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Upcoming Appointments</h3>
                    <a href="{{ route('patient.appointments') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">View All</a>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($upcomingAppointments ?? [] as $apt)
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                                        <span class="text-sm font-medium text-white">{{ substr($apt->doctor->name ?? '?', 0, 2) }}</span>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Dr. {{ $apt->doctor->name ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($apt->date)->format('M d, Y') }} at {{ $apt->time ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">{{ ucfirst($apt->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-sm text-center text-gray-500">No upcoming appointments.</div>
                    @endforelse
                </div>
            </div>

            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Prescriptions</h3>
                    <a href="{{ route('patient.prescriptions') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">View All</a>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($recentPrescriptions ?? [] as $rx)
                        <div class="p-4 hover:bg-gray-50">
                            <p class="text-sm font-medium text-gray-900">Prescription #{{ $rx->id }}</p>
                            <p class="text-xs text-gray-500">{{ $rx->created_at->format('M d, Y') }} - {{ $rx->diagnosis ?? 'N/A' }}</p>
                        </div>
                    @empty
                        <div class="p-6 text-sm text-center text-gray-500">No prescriptions yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
            </div>
            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('patient.create-appointment') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <div class="flex-shrink-0 p-2 bg-blue-100 rounded-lg">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-gray-700">Book Appointment</span>
                </a>
                <a href="{{ route('patient.appointments') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <div class="flex-shrink-0 p-2 bg-green-100 rounded-lg">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-gray-700">My Appointments</span>
                </a>
                <a href="{{ route('patient.medical-history') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <div class="flex-shrink-0 p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-gray-700">Medical History</span>
                </a>
                <a href="{{ route('patient.bills') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
                    <div class="flex-shrink-0 p-2 bg-red-100 rounded-lg">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <span class="ml-3 text-sm font-medium text-gray-700">My Bills</span>
                </a>
            </div>
        </div>
    </div>
@endsection
