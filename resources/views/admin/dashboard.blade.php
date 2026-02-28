@extends('layouts.customer')

@section('title', 'Admin Dashboard - BabiAuto')

@section('content')
<section class="pt-32 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar Navigation -->
            <aside class="w-full lg:w-64 shrink-0">
                <div class="sticky top-32 space-y-6">
                    @include('admin.partials.sidebar')

                    <div class="bg-blue-600 rounded-3xl p-8 text-white shadow-xl shadow-blue-200">
                        <h4 class="text-lg font-black mb-2 tracking-tight">System Status</h4>
                        <p class="text-blue-100 text-xs font-bold leading-relaxed mb-6">All systems are operational. Global availability is currently at 98.4%.</p>
                        <div class="h-1.5 w-full bg-blue-500/50 rounded-full overflow-hidden">
                            <div class="h-full w-[98%] bg-white rounded-full"></div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Dashboard Content -->
            <div class="flex-1 space-y-10">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Executive <span class="text-blue-600">Overview.</span></h1>
                        <p class="text-slate-400 font-bold text-xs uppercase tracking-widest mt-2">Fleet Management Control Panel</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Last Update</p>
                            <p class="text-xs font-bold text-slate-900 leading-none">{{ now()->format('H:i, d M Y') }}</p>
                        </div>
                        <div class="h-10 w-10 bg-green-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-green-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                        </div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $statConfigs = [
                            'vehicles' => ['icon' => 'M12 19l9 2-9-18-9 18 9-2zm0 0v-8', 'color' => 'blue'],
                            'active_rentals' => ['icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'green'],
                            'maintenance' => ['icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'color' => 'amber'],
                            'total_revenue' => ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'emerald'],
                        ];
                    @endphp

                    @foreach(['vehicles', 'active_rentals', 'maintenance', 'total_revenue'] as $key)
                        @if(isset($stats[$key]))
                            <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm group hover:shadow-xl hover:-translate-y-1 transition-all">
                                <div class="flex items-center justify-between mb-4">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ str_replace('_', ' ', $key) }}</p>
                                    <div class="p-2 rounded-lg bg-{{ $statConfigs[$key]['color'] ?? 'slate' }}-50 text-{{ $statConfigs[$key]['color'] ?? 'slate' }}-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $statConfigs[$key]['icon'] ?? '' }}" /></svg>
                                    </div>
                                </div>
                                <div class="flex items-baseline space-x-2">
                                    <span class="text-3xl font-black text-slate-900">
                                        {{ $key === 'total_revenue' ? '$' . number_format($stats[$key], 0) : $stats[$key] }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-[40px] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-10 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="text-xl font-bold text-slate-900">Recent Reservations</h3>
                        <a href="{{ route('admin.reservations.index') }}" class="text-xs font-black text-blue-600 uppercase tracking-widest hover:text-blue-700">View All Records</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50/50">
                                <tr>
                                    <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Client</th>
                                    <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Asset</th>
                                    <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Investment</th>
                                    <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($recent_reservations as $res)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-10 py-6">
                                            <div class="flex items-center space-x-3">
                                                <div class="h-9 w-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs font-black">
                                                    {{ substr($res->user->name, 0, 1) }}
                                                </div>
                                                <span class="text-sm font-bold text-slate-900">{{ $res->user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-10 py-6">
                                            <span class="text-sm font-bold text-slate-600">{{ $res->vehicle->make }} {{ $res->vehicle->model }}</span>
                                        </td>
                                        <td class="px-10 py-6">
                                            <span class="text-sm font-black text-slate-900">${{ number_format($res->total_amount, 0) }}</span>
                                        </td>
                                        <td class="px-10 py-6">
                                            <span class="inline-flex px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $res->status === 'confirmed' ? 'bg-green-50 text-green-600' : 'bg-amber-50 text-amber-600' }}">
                                                {{ $res->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
