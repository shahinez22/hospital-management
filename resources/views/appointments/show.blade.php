@extends('layouts.app')

@section('title', 'Appointment Details')

@section('header', 'Appointment Details')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('appointments.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Appointments
            </a>
            <div class="flex space-x-2">
                @if($appointment->status === 'scheduled' || $appointment->status === 'pending')
                    <form method="POST" action="{{ route('appointments.confirm', $appointment) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Confirm</button>
                    </form>
                    <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" onclick="return confirm('Cancel this appointment?')" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">Cancel</button>
                    </form>
                @endif
                @if($appointment->status === 'confirmed')
                    <form method="POST" action="{{ route('appointments.complete', $appointment) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Mark Completed</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="overflow-hidden bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Appointment Information</h3>
                    </div>
                    <div class="p-6">
                        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Appointment ID</dt>
                                <dd class="mt-1 text-sm text-gray-900">#{{ $appointment->id }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    @php
                                        $colors = ['scheduled' => 'bg-blue-100 text-blue-800', 'confirmed' => 'bg-green-100 text-green-800', 'completed' => 'bg-gray-100 text-gray-800', 'cancelled' => 'bg-red-100 text-red-800'];
                                        $color = $colors[$appointment->status] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $color }}">{{ ucfirst($appointment->status) }}</span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Patient</dt>
                                <dd class="mt-1 text-sm text-gray-900 flex items-center">
                                    <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center mr-2">
                                        <span class="text-xs font-medium text-white">{{ substr($appointment->patient->name ?? '?', 0, 2) }}</span>
                                    </div>
                                    {{ $appointment->patient->name ?? 'N/A' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Doctor</dt>
                                <dd class="mt-1 text-sm text-gray-900">Dr. {{ $appointment->doctor->name ?? 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Department</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $appointment->department->name ?? 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Type</dt>
                                <dd class="mt-1 text-sm text-gray-900 capitalize">{{ $appointment->type ?? 'General' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse($appointment->date)->format('l, F j, Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Time</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $appointment->time ?? 'N/A' }}</dd>
                            </div>
                        </dl>

                        @if($appointment->reason)
                            <div class="mt-6">
                                <dt class="text-sm font-medium text-gray-500">Reason</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $appointment->reason }}</dd>
                            </div>
                        @endif

                        @if($appointment->notes)
                            <div class="mt-4">
                                <dt class="text-sm font-medium text-gray-500">Notes</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $appointment->notes }}</dd>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="overflow-hidden bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Patient Info</h3>
                    </div>
                    <div class="p-6">
                        @if($appointment->patient)
                            <div class="text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-full">
                                    <span class="text-xl font-bold text-white">{{ substr($appointment->patient->name, 0, 2) }}</span>
                                </div>
                                <h4 class="mt-3 text-lg font-medium text-gray-900">{{ $appointment->patient->name }}</h4>
                                <p class="text-sm text-gray-500">{{ $appointment->patient->email }}</p>
                            </div>
                            <div class="mt-4 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Phone</span>
                                    <span class="text-gray-900">{{ $appointment->patient->phone ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Gender</span>
                                    <span class="text-gray-900">{{ ucfirst($appointment->patient->gender ?? 'N/A') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Blood Group</span>
                                    <span class="text-gray-900">{{ $appointment->patient->patient->blood_group ?? 'N/A' }}</span>
                                </div>
                            </div>
                        @else
                            <p class="text-sm text-gray-500">Patient information not available.</p>
                        @endif
                    </div>
                </div>

                <div class="mt-6 overflow-hidden bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Doctor Info</h3>
                    </div>
                    <div class="p-6">
                        @if($appointment->doctor)
                            <div class="text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-green-600 rounded-full">
                                    <span class="text-xl font-bold text-white">{{ substr($appointment->doctor->name, 0, 2) }}</span>
                                </div>
                                <h4 class="mt-3 text-lg font-medium text-gray-900">Dr. {{ $appointment->doctor->name }}</h4>
                                <p class="text-sm text-gray-500">{{ $appointment->doctor->doctor->specialization ?? 'General' }}</p>
                            </div>
                        @else
                            <p class="text-sm text-gray-500">Doctor information not available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
