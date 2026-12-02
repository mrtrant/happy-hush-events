@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">

        {{-- Clients --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Total Clients</p>
                    <p class="text-2xl sm:text-3xl font-bold mt-1 text-gray-900">
                        {{ number_format($statistics['clients']) }}
                    </p>
                </div>

                <div class="p-3 bg-blue-50 text-blue-600 rounded-lg text-xl sm:text-2xl">
                    👥
                </div>
            </div>
        </div>

        {{-- Bookings --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Total Bookings</p>
                    <p class="text-2xl sm:text-3xl font-bold mt-1 text-gray-900">
                        {{ number_format($statistics['bookings']) }}
                    </p>
                </div>

                <div class="p-3 bg-yellow-50 text-yellow-600 rounded-lg text-xl sm:text-2xl">
                    📋
                </div>
            </div>

            <div class="mt-3 text-xs sm:text-sm text-gray-600">
                <span class="font-semibold text-yellow-600">
                    {{ number_format($statistics['pending_bookings']) }}
                </span>
                pending review
            </div>
        </div>

        {{-- Events --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Upcoming Events</p>
                    <p class="text-2xl sm:text-3xl font-bold mt-1 text-gray-900">
                        {{ number_format($statistics['upcoming_events']) }}
                    </p>
                </div>

                <div class="p-3 bg-green-50 text-green-600 rounded-lg text-xl sm:text-2xl">
                    📅
                </div>
            </div>
        </div>

        {{-- Staff --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-gray-500">Staff</p>
                    <p class="text-2xl sm:text-3xl font-bold mt-1 text-gray-900">
                        {{ number_format($statistics['staff']) }}
                    </p>
                </div>

                <div class="p-3 bg-purple-50 text-purple-600 rounded-lg text-xl sm:text-2xl">
                    👤
                </div>
            </div>
        </div>

    </div>


    {{-- Financial Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
            <p class="text-xs sm:text-sm font-medium text-gray-500">
                Payments Received
            </p>

            <p class="text-xl sm:text-2xl font-bold mt-1 text-green-600">
                KES {{ number_format($statistics['payments_received'], 2) }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
            <p class="text-xs sm:text-sm font-medium text-gray-500">
                Outstanding Invoices
            </p>

            <p class="text-xl sm:text-2xl font-bold mt-1 text-red-600">
                KES {{ number_format($statistics['outstanding_invoices'], 2) }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6 sm:col-span-2 md:col-span-1">
            <p class="text-xs sm:text-sm font-medium text-gray-500">
                Active Services
            </p>

            <p class="text-xl sm:text-2xl font-bold mt-1 text-gray-900">
                {{ number_format($statistics['services']) }}
            </p>
        </div>

    </div>


    {{-- Main Dashboard Tables --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        {{-- Recent Bookings --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="px-4 py-3 sm:px-6 sm:py-4 border-b border-gray-200 bg-gray-50/50">
                <h2 class="font-semibold text-gray-800 text-base">
                    Recent Bookings
                </h2>
            </div>

            <div class="overflow-x-auto w-full">

                <table class="w-full text-left border-collapse min-w-[500px]">

                    <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 tracking-wider">
                        <tr>
                            <th class="px-4 sm:px-6 py-3">Booking</th>
                            <th class="px-4 sm:px-6 py-3">Client</th>
                            <th class="px-4 sm:px-6 py-3">Status</th>
                            <th class="px-4 sm:px-6 py-3 text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-sm text-gray-700">

                    @forelse($recentBookings as $booking)

                        <tr class="hover:bg-gray-50 transition-colors">

                            <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                <div class="font-medium text-gray-900">
                                    {{ $booking->booking_number }}
                                </div>

                                <div class="text-xs text-gray-500 font-mono">
                                    {{ $booking->created_at }}
                                </div>
                            </td>

                            <td class="px-4 sm:px-6 py-3.5">

                                <div class="font-medium text-gray-900 whitespace-nowrap">
                                    {{ $booking->first_name }} {{ $booking->last_name }}
                                </div>

                                @if($booking->organization_name)
                                    <div class="text-xs text-gray-500 whitespace-nowrap">
                                        {{ $booking->organization_name }}
                                    </div>
                                @endif

                            </td>

                            <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold
                                    @switch($booking->status)
                                        @case('Approved')
                                            bg-green-100 text-green-700
                                            @break

                                        @case('Pending Review')
                                            bg-yellow-100 text-yellow-700
                                            @break

                                        @case('Rejected')
                                            bg-red-100 text-red-700
                                            @break

                                        @case('Completed')
                                            bg-blue-100 text-blue-700
                                            @break

                                        @default
                                            bg-gray-100 text-gray-700
                                    @endswitch
                                ">
                                    {{ $booking->status }}
                                </span>
                            </td>

                            <td class="px-4 sm:px-6 py-3.5 text-right font-medium text-gray-900 whitespace-nowrap">
                                KES {{ number_format($booking->total_amount, 2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                No bookings found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Upcoming Events --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="px-4 py-3 sm:px-6 sm:py-4 border-b border-gray-200 bg-gray-50/50">
                <h2 class="font-semibold text-gray-800 text-base">
                    Upcoming Events
                </h2>
            </div>

            <div class="divide-y divide-gray-100">

                @forelse($upcomingEvents as $event)

                    <div class="px-4 sm:px-6 py-4 hover:bg-gray-50 transition-colors">

                        <div class="flex items-start justify-between gap-4">

                            <div>

                                <div class="font-medium text-gray-900">
                                    {{ $event->event_name }}
                                </div>

                                <div class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                    {{ $event->event_type_name ?? 'Event' }}
                                </div>

                                <div class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                    <span>📅 {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</span>
                                    @if($event->start_time)
                                        <span>· {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }}</span>
                                    @endif
                                </div>

                                @if($event->venue_name)
                                    <div class="text-xs text-gray-500 mt-0.5">
                                        📍 {{ $event->venue_name }}
                                    </div>
                                @endif

                            </div>

                            <div class="text-right whitespace-nowrap">

                                <div class="text-xs text-gray-400 uppercase tracking-wider font-semibold">
                                    Guests
                                </div>

                                <div class="font-bold text-gray-900 text-sm sm:text-base">
                                    {{ number_format($event->guest_count) }}
                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="px-6 py-8 text-center text-sm text-gray-500">
                        No upcoming events.
                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- Recent Payments --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="px-4 py-3 sm:px-6 sm:py-4 border-b border-gray-200 bg-gray-50/50">
            <h2 class="font-semibold text-gray-800 text-base">
                Recent Payments
            </h2>
        </div>

        <div class="overflow-x-auto w-full">

            <table class="w-full text-left border-collapse min-w-[650px]">

                <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500 tracking-wider">

                    <tr>
                        <th class="px-4 sm:px-6 py-3">Receipt</th>
                        <th class="px-4 sm:px-6 py-3">Invoice</th>
                        <th class="px-4 sm:px-6 py-3">Method</th>
                        <th class="px-4 sm:px-6 py-3">Date</th>
                        <th class="px-4 sm:px-6 py-3">Reference</th>
                        <th class="px-4 sm:px-6 py-3 text-right">Amount</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">

                @forelse($recentPayments as $payment)

                    <tr class="hover:bg-gray-50 transition-colors">

                        <td class="px-4 sm:px-6 py-3.5 font-medium text-gray-900 whitespace-nowrap">
                            {{ $payment->receipt_number }}
                        </td>

                        <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                            {{ $payment->invoice_number }}
                        </td>

                        <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                            {{ $payment->payment_method_name ?? '—' }}
                        </td>

                        <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                        </td>

                        <td class="px-4 sm:px-6 py-3.5 font-mono text-xs text-gray-500 whitespace-nowrap">
                            {{ $payment->transaction_reference ?? '—' }}
                        </td>

                        <td class="px-4 sm:px-6 py-3.5 text-right font-semibold text-green-600 whitespace-nowrap">
                            KES {{ number_format($payment->amount, 2) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">
                            No payments found.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection
