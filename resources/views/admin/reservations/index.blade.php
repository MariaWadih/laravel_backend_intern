@extends('layouts.customer')

@section('title', 'Reservations - Admin')

@section('content')
<section class="pt-32 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">

            <!-- Sidebar -->
            <aside class="w-full lg:w-64 shrink-0">
                @include('admin.partials.sidebar')
            </aside>

            <!-- Main Content -->
            <div class="flex-1 min-w-0">

                <!-- Header -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Reservations</h1>
                        <p class="text-slate-400 font-medium mt-1 text-sm">Manage and monitor all customer bookings</p>
                    </div>
                    <div class="hidden md:flex items-center gap-2 bg-white border border-slate-100 rounded-2xl px-5 py-3 shadow-sm">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs font-bold text-slate-500">{{ now()->format('d M Y') }}</span>
                    </div>
                </div>



                <!-- Table Card -->
                <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="px-4 py-4">
                        <table class="w-full text-left table-fixed">
                            <thead class="bg-slate-50 border-b border-slate-100">
                                <tr>
                                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">#</th>
                                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Client</th>
                                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Vehicle</th>
                                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Location</th>
                                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Dates</th>
                                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Total</th>
                                    <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($reservations as $reservation)
                                    <tr class="hover:bg-slate-50/60 transition-colors group">

                                        <!-- ID -->
                                        <td class="px-4 py-4">
                                            <span class="text-xs font-black text-slate-300">#{{ $reservation->id }}</span>
                                        </td>

                                        <!-- Client -->
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center text-xs font-black shrink-0 shadow-sm">
                                                    {{ strtoupper(substr($reservation->user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-slate-900 leading-tight">{{ $reservation->user->name }}</p>
                                                    <p class="text-[11px] text-slate-400 font-medium">{{ $reservation->user->email }}</p>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Vehicle -->
                                        <td class="px-4 py-4">
                                            <p class="text-sm font-bold text-slate-900 leading-tight">
                                                {{ $reservation->vehicle->make }} {{ $reservation->vehicle->model }}
                                            </p>
                                            <p class="text-[11px] text-slate-400 font-medium">{{ $reservation->vehicle->year }}</p>
                                        </td>

                                        <!-- Location -->
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-1.5 text-slate-600">
                                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                                <span class="text-sm font-semibold">{{ $reservation->pickupLocation->name ?? '—' }}</span>
                                            </div>
                                        </td>

                                        <!-- Dates -->
                                        <td class="px-4 py-4">
                                            <p class="text-xs font-bold text-slate-900 whitespace-nowrap">
                                                {{ $reservation->pickup_date->format('d M Y') }}
                                            </p>
                                            <p class="text-[11px] text-slate-400 font-medium whitespace-nowrap">
                                                → {{ $reservation->return_date->format('d M Y') }}
                                            </p>
                                        </td>

                                        <!-- Total -->
                                        <td class="px-4 py-4">
                                            <span class="text-base font-black text-slate-900">
                                                ${{ number_format($reservation->total_amount, 0) }}
                                            </span>
                                        </td>


                                        <!-- Actions -->
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-2">
                                                <!-- Status Dropdown -->
                                                <form action="{{ route('admin.reservations.status', $reservation) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select
                                                        name="status"
                                                        onchange="this.form.submit()"
                                                        class="text-xs font-bold border border-slate-200 rounded-xl px-3 py-2 bg-slate-50 text-slate-700 focus:ring-2 focus:ring-blue-500 cursor-pointer hover:border-blue-300 transition-all">
                                                        @foreach(['pending','confirmed','completed','cancelled'] as $status)
                                                            <option value="{{ $status }}" {{ $reservation->status === $status ? 'selected' : '' }}>
                                                                {{ ucfirst($status) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </form>

                                                <!-- Delete -->
                                                <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete reservation #{{ $reservation->id }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="p-2 rounded-xl bg-red-50 text-red-400 hover:bg-red-100 hover:text-red-600 transition-all border border-red-100">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-8 py-24 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <div class="w-16 h-16 rounded-3xl bg-slate-100 flex items-center justify-center mb-4">
                                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                                <p class="text-base font-bold text-slate-700 mb-1">No reservations yet</p>
                                                <p class="text-sm text-slate-400 font-medium">Reservations will appear here once customers book vehicles.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($reservations->hasPages())
                        <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/50">
                            {{ $reservations->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
