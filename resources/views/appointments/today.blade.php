@extends('layouts.app')

@section('title', "Today's Appointments")

@section('header', "Today's Appointments")

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-600">{{ now()->format('l, F j, Y') }}</p>
            <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">View All</a>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-4">
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <p class="text-sm font-medium text-gray-500">Total Today</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $totalToday ?? 0 }}</p>
                </div>
            </div>
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <p class="text-sm font-medium text-gray-500">Scheduled</p>
                    <p class="mt-1 text-2xl font-semibold text-blue-600">{{ $scheduled ?? 0 }}</p>
                </div>
            </div>
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <p class="text-sm font-medium text-gray-500">Confirmed</p>
                    <p class="mt-1 text-2xl font-semibold text-green-600">{{ $confirmed ?? 0 }}</p>
                </div>
            </div>
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <p class="text-sm font-medium text-gray-500">Completed</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-600">{{ $completed ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Time</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Patient</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Doctor</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Department</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Reason</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($appointments ?? [] as $apt)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $apt->time ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $apt->patient->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Dr. {{ $apt->doctor->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $apt->department->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $apt->reason ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $colors = ['scheduled' => 'bg-blue-100 text-blue-800', 'confirmed' => 'bg-green-100 text-green-800', 'completed' => 'bg-gray-100 text-gray-800', 'cancelled' => 'bg-red-100 text-red-800'];
                                        $color = $colors[$apt->status] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $color }}">{{ ucfirst($apt->status) }}</span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('appointments.show', $apt) }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-sm text-center text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p>No appointments scheduled for today.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
