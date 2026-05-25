<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('My Statistics') }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Appointments</div>
                    <div class="text-3xl font-bold">{{ $totalAppointments ?? 0 }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Prescriptions</div>
                    <div class="text-3xl font-bold">{{ $totalPrescriptions ?? 0 }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Spent</div>
                    <div class="text-3xl font-bold text-green-600">${{ number_format($totalSpent ?? 0, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
