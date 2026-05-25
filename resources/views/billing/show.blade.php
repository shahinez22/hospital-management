@extends('layouts.app')

@section('title', 'Invoice')

@section('header', 'Invoice #{{ $bill->invoice_number ?? $bill->id }}')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('billing.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Bills
            </a>
            <div class="flex space-x-2">
                <a href="#" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Print</a>
                @if($bill->status !== 'paid')
                    <a href="#" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Record Payment</a>
                @endif
            </div>
        </div>

        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-8">
                {{-- Invoice Header --}}
                <div class="flex items-center justify-between pb-8 border-b border-gray-200">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">INVOICE</h2>
                        <p class="mt-1 text-sm text-gray-500">#{{ $bill->invoice_number ?? $bill->id }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-gray-900">{{ config('app.name', 'Hospital Management') }}</p>
                        <p class="text-sm text-gray-500">123 Medical Center Drive</p>
                        <p class="text-sm text-gray-500">City, State 12345</p>
                        <p class="text-sm text-gray-500">Phone: (555) 123-4567</p>
                    </div>
                </div>

                {{-- Patient & Invoice Info --}}
                <div class="grid grid-cols-2 gap-8 py-8">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 uppercase">Bill To</h3>
                        <p class="mt-2 text-base font-medium text-gray-900">{{ $bill->patient->name ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500">{{ $bill->patient->email ?? '' }}</p>
                        <p class="text-sm text-gray-500">{{ $bill->patient->phone ?? '' }}</p>
                        <p class="text-sm text-gray-500">{{ $bill->patient->address ?? '' }}</p>
                    </div>
                    <div class="text-right">
                        <div class="space-y-1">
                            <p class="text-sm text-gray-500"><span class="font-medium">Invoice Date:</span> {{ $bill->created_at->format('M d, Y') }}</p>
                            <p class="text-sm text-gray-500"><span class="font-medium">Due Date:</span> {{ $bill->due_date ? \Carbon\Carbon::parse($bill->due_date)->format('M d, Y') : 'N/A' }}</p>
                            <p class="text-sm text-gray-500">
                                <span class="font-medium">Status:</span>
                                @php
                                    $colors = ['paid' => 'text-green-600', 'pending' => 'text-yellow-600', 'overdue' => 'text-red-600', 'cancelled' => 'text-gray-600'];
                                    $color = $colors[$bill->status] ?? 'text-gray-600';
                                @endphp
                                <span class="font-semibold {{ $color }}">{{ ucfirst($bill->status) }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Invoice Items --}}
                <table class="w-full mb-8">
                    <thead>
                        <tr class="border-t border-b border-gray-200">
                            <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="py-3 text-right text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="py-3 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                            <th class="py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($bill->items ?? []) as $item)
                            <tr class="border-b border-gray-100">
                                <td class="py-3 text-sm text-gray-900">{{ $item['description'] ?? $item->description ?? 'Service' }}</td>
                                <td class="py-3 text-sm text-right text-gray-500">{{ $item['quantity'] ?? $item->quantity ?? 1 }}</td>
                                <td class="py-3 text-sm text-right text-gray-500">${{ number_format($item['unit_price'] ?? $item->unit_price ?? 0, 2) }}</td>
                                <td class="py-3 text-sm text-right text-gray-900">${{ number_format(($item['quantity'] ?? $item->quantity ?? 1) * ($item['unit_price'] ?? $item->unit_price ?? 0), 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-sm text-center text-gray-500">No items listed.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Totals --}}
                <div class="flex justify-end">
                    <div class="w-64 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="text-gray-900">${{ number_format($bill->subtotal ?? 0, 2) }}</span>
                        </div>
                        @if($bill->discount > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Discount</span>
                                <span class="text-red-600">-${{ number_format($bill->discount ?? 0, 2) }}</span>
                            </div>
                        @endif
                        @if($bill->tax > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">Tax ({{ $bill->tax }}%)</span>
                                <span class="text-gray-900">${{ number_format(($bill->subtotal ?? 0) * ($bill->tax ?? 0) / 100, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between pt-2 border-t border-gray-200">
                            <span class="text-base font-semibold text-gray-900">Total</span>
                            <span class="text-base font-semibold text-gray-900">${{ number_format($bill->total ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>

                @if($bill->notes)
                    <div class="pt-8 mt-8 border-t border-gray-200">
                        <h4 class="text-sm font-medium text-gray-500 uppercase">Notes</h4>
                        <p class="mt-1 text-sm text-gray-700">{{ $bill->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Payment History --}}
        @if(($bill->payments ?? [])->count() > 0)
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Payment History</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Method</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">Amount</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Reference</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($bill->payments as $payment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">{{ $payment->method ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap text-sm font-medium text-gray-900">${{ number_format($payment->amount ?? 0, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $payment->reference ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
