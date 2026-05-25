@extends('layouts.app')

@section('title', 'Patient Details')

@section('header', 'Patient Details')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('doctor.patients') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Patients
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-1">
                <div class="overflow-hidden bg-white rounded-lg shadow">
                    <div class="p-6 text-center">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-600 rounded-full">
                            <span class="text-2xl font-bold text-white">{{ substr($patient->name, 0, 2) }}</span>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-gray-900">{{ $patient->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $patient->email }}</p>
                        <div class="flex justify-center mt-2 space-x-2">
                            <span class="inline-flex px-3 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">{{ $patient->patient->blood_group ?? 'N/A' }}</span>
                            @if($patient->patient && $patient->patient->allergies)
                                <span class="inline-flex px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">Allergies</span>
                            @endif
                        </div>
                    </div>
                    <div class="border-t border-gray-200">
                        <dl class="divide-y divide-gray-200">
                            <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $patient->phone ?? 'N/A' }}</dd>
                            </div>
                            <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Gender</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ ucfirst($patient->gender ?? 'N/A') }}</dd>
                            </div>
                            <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">DOB</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $patient->date_of_birth ? $patient->date_of_birth->format('M d, Y') : 'N/A' }}</dd>
                            </div>
                            <div class="px-4 py-3 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Emergency Contact</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $patient->patient->emergency_contact ?? 'N/A' }} ({{ $patient->patient->emergency_phone ?? '' }})</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="mt-6 overflow-hidden bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                    </div>
                    <div class="p-4 space-y-2">
                        <a href="{{ route('doctor.prescriptions.create', ['patient_id' => $patient->id]) }}" class="flex items-center w-full p-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100">
                            <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            New Prescription
                        </a>
                        <a href="{{ route('doctor.medical-records.create', ['patient_id' => $patient->id]) }}" class="flex items-center w-full p-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100">
                            <svg class="w-5 h-5 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            New Medical Record
                        </a>
                        <a href="#" class="flex items-center w-full p-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-lg hover:bg-gray-100">
                            <svg class="w-5 h-5 mr-3 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Book Appointment
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="overflow-hidden bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Medical Records</h3>
                    </div>
                    <div class="divide-y divide-gray-200">
                        @forelse(($patient->medicalRecords ?? []) as $record)
                            <div class="p-4 hover:bg-gray-50">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $record->title ?? 'Record' }}</p>
                                        <p class="text-xs text-gray-500">{{ $record->type ?? 'General' }} - {{ $record->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">{{ $record->type ?? 'General' }}</span>
                                </div>
                                <p class="mt-2 text-sm text-gray-600">{{ Str::limit($record->description ?? '', 150) }}</p>
                            </div>
                        @empty
                            <div class="p-6 text-sm text-center text-gray-500">No medical records found.</div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-6 overflow-hidden bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Prescriptions</h3>
                    </div>
                    <div class="divide-y divide-gray-200">
                        @forelse(($patient->prescriptions ?? []) as $prescription)
                            <div class="p-4 hover:bg-gray-50">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Prescription #{{ $prescription->id }}</p>
                                        <p class="text-xs text-gray-500">{{ $prescription->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <a href="{{ route('doctor.prescriptions.index') }}" class="text-sm text-blue-600 hover:text-blue-500">View</a>
                                </div>
                                <p class="mt-1 text-sm text-gray-600">{{ Str::limit($prescription->diagnosis ?? '', 100) }}</p>
                            </div>
                        @empty
                            <div class="p-6 text-sm text-center text-gray-500">No prescriptions found.</div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-6 overflow-hidden bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Appointment History</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Date</th>
                                    <th scope="col" class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Time</th>
                                    <th scope="col" class="px-4 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse(($patient->appointments ?? []) as $apt)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ \Carbon\Carbon::parse($apt->date)->format('M d, Y') }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $apt->time ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @php
                                                $c = ['scheduled' => 'bg-blue-100 text-blue-800', 'confirmed' => 'bg-green-100 text-green-800', 'completed' => 'bg-gray-100 text-gray-800', 'cancelled' => 'bg-red-100 text-red-800'];
                                            @endphp
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $c[$apt->status] ?? 'bg-gray-100 text-gray-800' }}">{{ ucfirst($apt->status) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-6 text-sm text-center text-gray-500">No appointments found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
