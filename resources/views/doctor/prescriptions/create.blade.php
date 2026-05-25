@extends('layouts.app')

@section('title', 'Create Prescription')

@section('header', 'Create Prescription')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">New Prescription</h3>
            </div>
            <form method="POST" action="{{ route('doctor.prescriptions.store') }}" class="p-6 space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="patient_id" class="block text-sm font-medium text-gray-700">Patient</label>
                        <select name="patient_id" id="patient_id" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('patient_id') border-red-500 @enderror">
                            <option value="">Select Patient</option>
                            @foreach($patients ?? [] as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id', request('patient_id')) == $patient->id ? 'selected' : '' }}>{{ $patient->name }} - {{ $patient->email }}</option>
                            @endforeach
                        </select>
                        @error('patient_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="follow_up_date" class="block text-sm font-medium text-gray-700">Follow-up Date</label>
                        <input type="date" name="follow_up_date" id="follow_up_date" value="{{ old('follow_up_date') }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('follow_up_date') border-red-500 @enderror">
                        @error('follow_up_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="diagnosis" class="block text-sm font-medium text-gray-700">Diagnosis</label>
                    <textarea name="diagnosis" id="diagnosis" rows="2" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('diagnosis') border-red-500 @enderror">{{ old('diagnosis') }}</textarea>
                    @error('diagnosis') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Medicines --}}
                <div x-data="{ medicines: [{ name: '', dosage: '', frequency: '', duration: '', notes: '' }] }">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-medium text-gray-700">Medicines</label>
                        <button type="button" @click="medicines.push({ name: '', dosage: '', frequency: '', duration: '', notes: '' })" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-100 rounded-lg hover:bg-blue-200">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Medicine
                        </button>
                    </div>
                    <div class="mt-2 space-y-3">
                        <template x-for="(medicine, index) in medicines" :key="index">
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700" x-text="'Medicine #' + (index + 1)"></span>
                                    <button type="button" @click="medicines.splice(index, 1)" x-show="medicines.length > 1" class="text-red-500 hover:text-red-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                                    <div>
                                        <input type="text" :name="'medicines[' + index + '][name]'" x-model="medicine.name" placeholder="Medicine name" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <input type="text" :name="'medicines[' + index + '][dosage]'" x-model="medicine.dosage" placeholder="Dosage (e.g. 500mg)" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <input type="text" :name="'medicines[' + index + '][frequency]'" x-model="medicine.frequency" placeholder="Frequency (e.g. 3x/day)" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <input type="text" :name="'medicines[' + index + '][duration]'" x-model="medicine.duration" placeholder="Duration (e.g. 7 days)" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <input type="text" :name="'medicines[' + index + '][notes]'" x-model="medicine.notes" placeholder="Notes" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div>
                    <label for="tests" class="block text-sm font-medium text-gray-700">Recommended Tests</label>
                    <textarea name="tests" id="tests" rows="2" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('tests') border-red-500 @enderror">{{ old('tests') }}</textarea>
                    @error('tests') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Additional Notes</label>
                    <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('notes') border-red-500 @enderror">{{ old('notes') }}</textarea>
                    @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end space-x-3">
                    <a href="{{ route('doctor.prescriptions.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Create Prescription</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('prescriptionForm', () => ({
            medicines: [{
                name: '',
                dosage: '',
                frequency: '',
                duration: '',
                notes: ''
            }],
            addMedicine() {
                this.medicines.push({
                    name: '',
                    dosage: '',
                    frequency: '',
                    duration: '',
                    notes: ''
                });
            },
            removeMedicine(index) {
                if (this.medicines.length > 1) {
                    this.medicines.splice(index, 1);
                }
            }
        }));
    });
</script>
@endpush
