@extends('layouts.app')

@section('title', 'Medical History')

@section('header', 'Medical History')

@section('content')
    <div class="space-y-6">
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Medical Records</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($medicalRecords ?? [] as $record)
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2">
                                    <h4 class="text-sm font-semibold text-gray-900">{{ $record->title ?? 'Medical Record' }}</h4>
                                    <span class="inline-flex px-2 py-0.5 text-xs font-medium text-blue-800 bg-blue-100 rounded-full">{{ $record->type ?? 'General' }}</span>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Dr. {{ $record->doctor->name ?? 'N/A' }} &middot; {{ $record->created_at->format('M d, Y') }}</p>
                                @if($record->description)
                                    <p class="mt-2 text-sm text-gray-600">{{ Str::limit($record->description, 200) }}</p>
                                @endif
                                @if($record->diagnosis)
                                    <div class="mt-2">
                                        <span class="text-xs font-medium text-gray-500">Diagnosis:</span>
                                        <p class="text-sm text-gray-700">{{ $record->diagnosis }}</p>
                                    </div>
                                @endif
                                @if($record->treatment)
                                    <div class="mt-1">
                                        <span class="text-xs font-medium text-gray-500">Treatment:</span>
                                        <p class="text-sm text-gray-700">{{ Str::limit($record->treatment, 150) }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-sm text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p>No medical records found.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Prescriptions</h3>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($prescriptions ?? [] as $rx)
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex items-start justify-between">
                            <div>
                                <h4 class="text-sm font-semibold text-gray-900">Prescription #{{ $rx->id }}</h4>
                                <p class="text-xs text-gray-500">Dr. {{ $rx->doctor->name ?? 'N/A' }} &middot; {{ $rx->created_at->format('M d, Y') }}</p>
                                @if($rx->diagnosis)
                                    <p class="mt-1 text-sm text-gray-600"><span class="font-medium">Diagnosis:</span> {{ $rx->diagnosis }}</p>
                                @endif
                                @if($rx->medicines && count($rx->medicines) > 0)
                                    <div class="mt-2">
                                        <span class="text-xs font-medium text-gray-500">Medicines:</span>
                                        <ul class="mt-1 space-y-0.5">
                                            @foreach($rx->medicines as $med)
                                                <li class="text-sm text-gray-600">&bull; {{ $med['name'] ?? '' }} - {{ $med['dosage'] ?? '' }}, {{ $med['frequency'] ?? '' }} for {{ $med['duration'] ?? '' }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-sm text-center text-gray-500">No prescriptions found.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
