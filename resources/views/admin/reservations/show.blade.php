@extends('layouts.customer')

@section('title', 'Reservation Detail - BabiAuto Admin')

@section('content')
<section class="pt-32 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar -->
            <aside class="w-full lg:w-64 shrink-0">
                <div class="sticky top-32">
                    @include('admin.partials.sidebar')
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 space-y-8">
                <!-- Simple Header -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.reservations.index') }}" class="p-2.5 bg-white rounded-xl border border-slate-100 text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                        </a>
                        <h1 class="text-xl font-black text-slate-900 uppercase tracking-tight">Order #{{ $reservation->id }}</h1>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-50 border border-green-100 text-green-600 px-6 py-4 rounded-2xl font-bold text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                    <!-- Essential Rental Info -->
                    <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-8 lg:p-10 space-y-10">
                        <!-- Vehicle -->
                        <div class="flex flex-col space-y-4">
                            <div class="w-full h-48 bg-slate-50 rounded-3xl overflow-hidden border border-slate-100">
                                @php
                                    $resImgSrc = $reservation->vehicle->image_url
                                        ? (str_starts_with($reservation->vehicle->image_url, 'http') ? $reservation->vehicle->image_url : asset($reservation->vehicle->image_url))
                                        : 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=600';
                                @endphp
                                <img src="{{ $resImgSrc }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex items-end justify-between">
                                <div>
                                    <h2 class="text-3xl font-black text-slate-900 leading-tight">{{ $reservation->vehicle->make }} {{ $reservation->vehicle->model }}</h2>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">{{ $reservation->vehicle->plate_number }} • {{ $reservation->vehicle->year }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule (Clean Stack) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-10 border-t border-slate-50">
                            <div class="space-y-6">
                                <div>
                                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-2">Pick-up Details</p>
                                    <p class="text-base font-black text-slate-900">{{ $reservation->pickup_date->format('M d, Y') }}</p>
                                    <p class="text-xs font-bold text-slate-400 mt-1">@ {{ $reservation->pickup_date->format('H:i') }} • {{ $reservation->pickupLocation->name }}</p>
                                </div>
                            </div>
                            <div class="space-y-6">
                                <div>
                                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-2">Return Details</p>
                                    <p class="text-base font-black text-slate-900">{{ $reservation->return_date->format('M d, Y') }}</p>
                                    <p class="text-xs font-bold text-slate-400 mt-1">@ {{ $reservation->return_date->format('H:i') }} • {{ $reservation->returnLocation->name }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Customer Mini -->
                        <div class="pt-10 border-t border-slate-50 grid grid-cols-2 gap-8">
                            <div>
                                <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-2">Customer</p>
                                <p class="text-sm font-black text-slate-900">{{ $reservation->full_name }}</p>
                                <p class="text-xs font-bold text-blue-600 mt-0.5">{{ $reservation->phone }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-2">Total Amount</p>
                                <p class="text-xl font-black text-slate-900">${{ number_format($reservation->total_amount, 0) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions Area -->
                    <div class="space-y-8">
                        <!-- Status Update -->
                        <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-8">
                            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6">Execution Status</h3>
                            <form action="{{ route('admin.reservations.status', $reservation->id) }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none font-bold text-slate-900 text-xs focus:ring-2 focus:ring-blue-600/10 appearance-none">
                                    <option value="pending" {{ $reservation->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $reservation->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ $reservation->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $reservation->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="w-full py-4 rounded-2xl bg-slate-900 text-white font-black text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-all">
                                    Update Reservation
                                </button>
                            </form>
                        </div>

                        <!-- Payment History (If any) -->
                        @if($reservation->payments->count() > 0)
                        <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-8">
                            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6">Financial Records</h3>
                            <div class="space-y-3">
                                @foreach($reservation->payments as $payment)
                                    <a href="{{ route('admin.payments.show', $payment->id) }}" class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 hover:bg-white border border-transparent hover:border-slate-100 transition-all group">
                                        <div>
                                            <p class="text-[10px] font-black text-slate-900 tracking-tight capitalize">{{ $payment->method }}</p>
                                            <p class="text-[9px] font-bold text-slate-400 mt-0.5 tracking-widest">{{ strtoupper($payment->transaction_ref) }}</p>
                                        </div>
                                        <div class="text-right flex items-center space-x-3">
                                            <span class="text-[10px] font-black text-slate-900">${{ number_format($payment->amount, 0) }}</span>
                                            <svg class="w-3 h-3 text-slate-300 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" /></svg>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
