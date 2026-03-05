@extends('layouts.customer')

@section('title', 'My Dashboard - BabiAuto')

@section('content')
<section class="pt-28 pb-20 px-4 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto">


        <div class="max-w-3xl mx-auto space-y-8">

            @forelse($reservations as $res)

                @php
                    $statusClass = match($res->status) {
                        'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                        'confirmed' => 'bg-blue-50 text-blue-600 border-blue-100',
                        'active' => 'bg-green-50 text-green-600 border-green-100',
                        'completed' => 'bg-slate-50 text-slate-600 border-slate-100',
                        'cancelled' => 'bg-red-50 text-red-600 border-red-100',
                        default => 'bg-slate-50 text-slate-600'
                    };
                @endphp

                <div class="bg-white rounded-[40px] border border-slate-100 shadow-sm overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all">
                    <div class="flex flex-col md:flex-row">

                        <!-- Car Image -->
                        <div class="md:w-48 h-28 md:h-28 overflow-hidden relative flex-none">
                            @php
                                $dashImgSrc = $res->vehicle->image_url
                                    ? (str_starts_with($res->vehicle->image_url, 'http') ? $res->vehicle->image_url : asset($res->vehicle->image_url))
                                    : 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&q=80&w=600';
                            @endphp
                            <img src="{{ $dashImgSrc }}"
                                 alt="Car"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>

                        <!-- Details -->
                        <div class="flex-1 p-3">

                            <!-- Title + Status -->
                            <div class="flex items-start justify-between gap-3 mb-2">
                                <div class="min-w-0">
                                    <h3 class="text-xl font-black text-slate-900 leading-tight truncate">
                                        {{ $res->vehicle->make }} {{ $res->vehicle->model }}
                                    </h3>
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                                        {{ $res->vehicle->year }} · {{ $res->vehicle->daily_rate }}/Day
                                    </p>
                                </div>

                                <span class="shrink-0 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest border {{ $statusClass }}">
                                    {{ strtoupper($res->status) }}
                                </span>
                            </div>

                            <!-- Reservation Info -->
                            <div class="grid grid-cols-2 gap-x-10 gap-y-2 mb-3">

                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pick-up</p>
                                    <p class="text-sm font-bold text-slate-900">
                                        {{ $res->pickup_date->format('d M Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Return</p>
                                    <p class="text-sm font-bold text-slate-900">
                                        {{ $res->return_date->format('d M Y') }}
                                    </p>
                                </div>

                                <div class="col-span-2">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Paid</p>
                                    <p class="text-sm font-black text-blue-600">
                                        ${{ number_format($res->total_amount, 2) }}
                                    </p>
                                </div>

                            </div>

                            <!-- Location -->
                            <div class="pt-2 border-t border-slate-100">
                                <div class="flex items-center text-slate-400 text-xs font-bold">
                                    <svg class="w-4 h-4 mr-1.5 shrink-0"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="truncate">
                                        {{ $res->pickupLocation->name ?? 'Point of Collection' }}
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            @empty
                <div class="bg-white rounded-[40px] border border-slate-100 shadow-sm pt-20 pb-20 px-12 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">No Reservations Yet</h3>
                    <p class="text-slate-500 mb-8">
                        You haven't made any car reservations yet. Discover our premium fleet today!
                    </p>
                    <a href="{{ route('vehicles.index') }}"
                       class="inline-flex items-center px-8 py-4 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 transition-all shadow-xl shadow-blue-100">
                        Explore All Vehicles
                    </a>
                </div>
            @endforelse

        </div>
    </div>
</section>
@endsection