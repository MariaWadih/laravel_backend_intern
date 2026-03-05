@extends('layouts.customer')

@section('title', 'Manage Fleet - BabiAuto Admin')

@section('content')
<section class="pt-32 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar Navigation (Same as Dashboard) -->
            <aside class="w-full lg:w-64 shrink-0">
                <div class="sticky top-32 space-y-6">
                    @include('admin.partials.sidebar')
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 space-y-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Fleet <span class="text-blue-600">Assets.</span></h1>
                        <p class="text-slate-400 font-bold text-xs uppercase tracking-widest mt-2">Manage your luxury vehicle inventory</p>
                    </div>
                    <a href="{{ route('admin.vehicles.create') }}" class="px-8 py-4 rounded-2xl bg-blue-600 text-white font-bold text-xs uppercase tracking-widest hover:bg-blue-700 shadow-xl shadow-blue-100 transition-all flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
                        <span>Add Vehicle</span>
                    </a>
                </div>

                <div class="bg-white rounded-[40px] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50/50">
                                <tr>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Asset & Specs</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Class</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Location</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Plates</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pricing Tiers</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($vehicles as $vehicle)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-6">
                                            <div class="flex items-center space-x-3">
                                                <div class="h-10 w-16 bg-slate-100 rounded-lg overflow-hidden shrink-0">
                                                    @php
                                                        $adminImgSrc = $vehicle->image_url
                                                            ? (str_starts_with($vehicle->image_url, 'http') ? $vehicle->image_url : asset($vehicle->image_url))
                                                            : 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=200';
                                                    @endphp
                                                    <img src="{{ $adminImgSrc }}" class="w-full h-full object-cover">
                                                </div>
                                                <div class="flex flex-col">
                                                    <span class="text-sm font-bold text-slate-900">{{ $vehicle->make }} {{ $vehicle->model }}</span>
                                                    <div class="flex items-center space-x-2 mt-1">
                                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">{{ $vehicle->year }}</span>
                                                        @if($vehicle->color)
                                                            <span class="text-[10px] font-bold text-blue-500 uppercase tracking-tight bg-blue-50 px-1.5 py-0.5 rounded">{{ $vehicle->color }}</span>
                                                        @endif
                                                    </div>
                                                    @if($vehicle->description)
                                                        <p class="text-[10px] text-slate-400 italic mt-1 max-w-[200px] truncate">{{ $vehicle->description }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <span class="px-3 py-1 bg-slate-100 rounded-lg text-[10px] font-bold text-slate-600 uppercase">{{ $vehicle->category->name }}</span>
                                        </td>
                                        <td class="px-6 py-6 font-bold text-slate-500">
                                            @if($vehicle->location)
                                                <div class="flex items-center text-slate-500 space-x-1.5">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                                    <span class="text-xs font-bold">{{ $vehicle->location->name }}</span>
                                                </div>
                                            @else
                                                <span class="text-[10px] font-bold text-slate-300 uppercase italic">Not assigned</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-6">
                                            <span class="text-sm font-mono font-bold text-slate-500">{{ $vehicle->plate_number }}</span>
                                        </td>
                                        <td class="px-6 py-6">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-black text-blue-600">${{ number_format($vehicle->daily_rate, 0) }}<span class="text-[10px] text-slate-400 font-bold ml-1">/day</span></span>
                                                @if($vehicle->weekly_rate)
                                                    <span class="text-[10px] font-bold text-slate-500 mt-1">${{ number_format($vehicle->weekly_rate, 0) }}<span class="text-[9px] text-slate-400 ml-0.5">/wk</span></span>
                                                @endif
                                                @if($vehicle->monthly_rate)
                                                    <span class="text-[10px] font-bold text-slate-500 mt-0.5">${{ number_format($vehicle->monthly_rate, 0) }}<span class="text-[9px] text-slate-400 ml-0.5">/mo</span></span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-6">
                                            <span class="inline-flex px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest {{ $vehicle->status === 'available' ? 'bg-green-50 text-green-600' : ($vehicle->status === 'maintenance' ? 'bg-orange-50 text-orange-600' : 'bg-red-50 text-red-600') }}">
                                                {{ $vehicle->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-6 text-right space-x-2">
                                            <div class="flex items-center justify-end space-x-2">
                                                <a href="{{ route('admin.vehicles.edit', $vehicle->id) }}" class="p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-blue-600 transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                                </a>
                                                <form action="{{ route('admin.vehicles.destroy', $vehicle->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this vehicle from the fleet?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-red-500 transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                    </button>
                                                </form>
                                            </div>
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
