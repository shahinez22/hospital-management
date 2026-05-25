<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Invoice') }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('billing.update', $billing->id) }}">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Patient</label>
                            <select name="patient_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach($patients as $p)
                                <option value="{{ $p->id }}" {{ $billing->patient_id == $p->id ? 'selected' : '' }}>{{ $p->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Appointment</label>
                            <select name="appointment_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">None</option>
                                @foreach($appointments as $a)
                                <option value="{{ $a->id }}" {{ $billing->appointment_id == $a->id ? 'selected' : '' }}>#{{ $a->id }} - {{ $a->patient->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Subtotal</label>
                            <input type="number" step="0.01" name="subtotal" value="{{ $billing->subtotal }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach(['pending','partial','paid','cancelled','refunded'] as $s)
                                <option value="{{ $s }}" {{ $billing->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <x-primary-button>{{ __('Update Invoice') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
