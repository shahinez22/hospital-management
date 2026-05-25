<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Doctor Statistics') }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Appointments</div>
                    <div class="text-3xl font-bold">{{ $totalAppointments ?? 0 }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Patients</div>
                    <div class="text-3xl font-bold">{{ $totalPatients ?? 0 }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Rating</div>
                    <div class="text-3xl font-bold text-yellow-500">{{ $averageRating ?? '0.00' }} / 5</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
