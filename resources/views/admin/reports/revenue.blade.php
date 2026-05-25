@extends('layouts.app')

@section('title', 'Revenue Report')

@section('header', 'Revenue Report')

@section('content')
    <div class="space-y-6">
        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="p-6">
                <form method="GET" action="{{ route('admin.reports.revenue') }}" class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div>
                        <label for="from" class="block text-sm font-medium text-gray-700">From</label>
                        <input type="date" name="from" id="from" value="{{ request('from', now()->startOfMonth()->format('Y-m-d')) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="to" class="block text-sm font-medium text-gray-700">To</label>
                        <input type="date" name="to" id="to" value="{{ request('to', now()->format('Y-m-d')) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">Generate Report</button>
                    <a href="{{ route('admin.reports.revenue') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Reset</a>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($totalRevenue ?? 0, 2) }}</p>
                </div>
            </div>
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <p class="text-sm font-medium text-gray-500">Paid</p>
                    <p class="mt-1 text-2xl font-semibold text-green-600">${{ number_format($paidRevenue ?? 0, 2) }}</p>
                </div>
            </div>
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="p-5">
                    <p class="text-sm font-medium text-gray-500">Pending</p>
                    <p class="mt-1 text-2xl font-semibold text-yellow-600">${{ number_format($pendingRevenue ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Revenue Chart</h3>
            </div>
            <div class="flex items-center justify-center p-12 bg-gray-50">
                <div class="text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">Revenue chart will be rendered here using a charting library.</p>
                </div>
            </div>
        </div>

        <div class="overflow-hidden bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Revenue Breakdown by Status</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Invoice #</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Patient</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Date</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">Amount</th>
                            <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($revenues ?? [] as $revenue)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $revenue->invoice_number ?? $revenue->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $revenue->patient->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $revenue->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4 text-right whitespace-nowrap text-sm font-medium text-gray-900">${{ number_format($revenue->total ?? 0, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $sColors = ['paid' => 'bg-green-100 text-green-800', 'pending' => 'bg-yellow-100 text-yellow-800', 'overdue' => 'bg-red-100 text-red-800', 'cancelled' => 'bg-gray-100 text-gray-800'];
                                        $sColor = $sColors[$revenue->status] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $sColor }}">{{ ucfirst($revenue->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-sm text-center text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                    <p>No revenue data found for the selected period.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
