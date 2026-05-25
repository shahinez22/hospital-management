@extends('layouts.app')

@section('title', 'Our Doctors')

@section('header', 'Our Doctors')

@section('content')
    <div class="space-y-6">
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <form method="GET" action="{{ route('patient.doctors') }}" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label for="search" class="block text-sm font-medium text-gray-700">Search Doctor</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Search by name or specialization..." class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="sm:w-56">
                        <label for="department_id" class="block text-sm font-medium text-gray-700">Department</label>
                        <select name="department_id" id="department_id" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Departments</option>
                            @foreach($departments ?? [] as $dept)
                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Filter</button>
                    <a href="{{ route('patient.doctors') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Reset</a>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($doctors ?? [] as $doctor)
                <div class="overflow-hidden bg-white rounded-lg shadow">
                    <div class="p-6">
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-full">
                                <span class="text-xl font-bold text-white">{{ substr($doctor->name, 0, 2) }}</span>
                            </div>
                            <h3 class="mt-3 text-lg font-semibold text-gray-900">Dr. {{ $doctor->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $doctor->doctor->specialization ?? 'General' }}</p>
                            <div class="flex items-center justify-center mt-2">
                                <span class="inline-flex px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">{{ $doctor->doctor->department->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                        <div class="mt-4 space-y-2">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Experience</span>
                                <span class="font-medium text-gray-900">{{ $doctor->doctor->experience_years ?? 0 }} years</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Fee</span>
                                <span class="font-medium text-gray-900">${{ number_format($doctor->doctor->consultation_fee ?? 0, 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Rating</span>
                                <span class="font-medium text-gray-900">{{ number_format($doctor->doctor->rating ?? 0, 1) }} / 5</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('patient.create-appointment') }}" class="block w-full px-4 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700">Book Appointment</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="py-12 text-sm text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p>No doctors found.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
