@extends('layouts.app')

@section('title', 'Create Bill')

@section('header', 'Create Bill')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">New Invoice</h3>
            </div>
            <form method="POST" action="{{ route('billing.store') }}" class="p-6 space-y-6">
                @csrf

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="patient_id" class="block text-sm font-medium text-gray-700">Patient</label>
                        <select name="patient_id" id="patient_id" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('patient_id') border-red-500 @enderror">
                            <option value="">Select Patient</option>
                            @foreach($patients ?? [] as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>{{ $patient->name }} - {{ $patient->email }}</option>
                            @endforeach
                        </select>
                        @error('patient_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="appointment_id" class="block text-sm font-medium text-gray-700">Appointment <span class="text-gray-400">(optional)</span></label>
                        <select name="appointment_id" id="appointment_id" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('appointment_id') border-red-500 @enderror">
                            <option value="">No Appointment</option>
                            @foreach($appointments ?? [] as $apt)
                                <option value="{{ $apt->id }}" {{ old('appointment_id') == $apt->id ? 'selected' : '' }}>#{{ $apt->id }} - {{ $apt->patient->name ?? 'N/A' }} ({{ \Carbon\Carbon::parse($apt->date)->format('M d') }})</option>
                            @endforeach
                        </select>
                        @error('appointment_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Invoice Items --}}
                <div x-data="{ items: [{ description: '', quantity: 1, unit_price: 0 }] }">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-medium text-gray-700">Invoice Items</label>
                        <button type="button" @click="items.push({ description: '', quantity: 1, unit_price: 0 })" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-100 rounded-lg hover:bg-blue-200">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Item
                        </button>
                    </div>
                    <div class="mt-2 space-y-3">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700" x-text="'Item #' + (index + 1)"></span>
                                    <button type="button" @click="items.splice(index, 1)" x-show="items.length > 1" class="text-red-500 hover:text-red-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-4">
                                    <div class="sm:col-span-2">
                                        <input type="text" :name="'items[' + index + '][description]'" x-model="item.description" placeholder="Description" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <input type="number" :name="'items[' + index + '][quantity]'" x-model="item.quantity" min="1" placeholder="Qty" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <input type="number" step="0.01" :name="'items[' + index + '][unit_price]'" x-model="item.unit_price" min="0" placeholder="Price" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div>
                        <label for="subtotal" class="block text-sm font-medium text-gray-700">Subtotal</label>
                        <input type="number" step="0.01" name="subtotal" id="subtotal" value="{{ old('subtotal', 0) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('subtotal') border-red-500 @enderror">
                        @error('subtotal') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tax" class="block text-sm font-medium text-gray-700">Tax (%)</label>
                        <input type="number" step="0.01" name="tax" id="tax" value="{{ old('tax', 0) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('tax') border-red-500 @enderror">
                        @error('tax') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="discount" class="block text-sm font-medium text-gray-700">Discount</label>
                        <input type="number" step="0.01" name="discount" id="discount" value="{{ old('discount', 0) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 @error('discount') border-red-500 @enderror">
                        @error('discount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Method</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Credit/Debit Card</option>
                            <option value="insurance" {{ old('payment_method') == 'insurance' ? 'selected' : '' }}>Insurance</option>
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                        </select>
                    </div>
                    <div>
                        <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
                        <input type="date" name="due_date" id="due_date" value="{{ old('due_date', now()->addDays(30)->format('Y-m-d')) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes <span class="text-gray-400">(optional)</span></label>
                    <textarea name="notes" id="notes" rows="2" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('notes') }}</textarea>
                </div>

                <div class="flex items-center justify-end space-x-3">
                    <a href="{{ route('billing.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Create Invoice</button>
                </div>
            </form>
        </div>
    </div>
@endsection
