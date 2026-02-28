@extends('layouts.customer')

@section('title', 'Explore Fleet - BabiAuto')

@section('content')
<section class="relative pt-32 pb-16 bg-slate-900 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&q=80&w=2000" class="w-full h-full object-cover">
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">Our <span class="text-blue-500">Fleet.</span></h1>
        <p class="text-slate-400 max-w-xl text-md font-medium leading-relaxed">Discover our handpicked selection of premium vehicles for every journey.</p>
        @if(request('search'))
            <p class="mt-3 text-blue-300 font-semibold text-sm">Showing results for: "<span class="text-white">{{ request('search') }}</span>"</p>
        @endif
    </div>
</section>

<section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-72 shrink-0">
            <div class="sticky top-28 space-y-8">
                <!-- Search Box -->
                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center">
                        <span>Refine Search</span>
                    </h3>
                    <form action="{{ route('vehicles.index') }}" method="GET">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent transition-all">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Search brand or model..."
                                   class="flex-1 border-none p-0 m-0 bg-transparent focus:ring-0 font-semibold text-slate-900 placeholder:text-slate-400 text-sm leading-none">
                        </div>
                    </form>
                </div>

                <!-- Categories -->
                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-4">
                        Categories
                    </h3>
                    <div class="space-y-1.5">
                        <a href="{{ route('vehicles.index', ['search' => request('search')]) }}"
                           class="flex items-center justify-between px-4 py-3 rounded-xl transition-all {{ !request('category') ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50' }}">
                            <span class="font-bold text-sm">All Vehicles</span>
                        </a>
                        @foreach($categories as $category)
                            <a href="{{ route('vehicles.index', ['category' => $category->id, 'search' => request('search')]) }}"
                               class="flex items-center justify-between px-4 py-3 rounded-xl transition-all {{ request('category') == $category->id ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50' }}">
                                <span class="font-bold text-sm">{{ $category->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </aside>

        <!-- Vehicle Grid -->
        <div class="flex-1">
            <div class="flex items-center justify-between mb-8">
                <p class="text-sm text-slate-500 font-semibold">
                    <span class="font-black text-slate-900">{{ $vehicles->total() }}</span> vehicles found
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($vehicles as $vehicle)
                    <div class="group bg-white rounded-3xl border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 p-4">
                        <div class="relative h-56 overflow-hidden bg-slate-100 rounded-2xl">
                            <img src="{{ $vehicle->image_url ?? 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=1000' }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 alt="{{ $vehicle->make }} {{ $vehicle->model }}">
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 bg-white/90 backdrop-blur-sm rounded-lg text-slate-900 font-bold text-[10px] uppercase shadow-sm">
                                    {{ $vehicle->category->name }}
                                </span>
                            </div>
                        </div>
                        <div class="mt-4 px-2 pb-2">
                            <div class="flex justify-between items-start mb-5">
                                <div>
                                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">{{ $vehicle->make }} {{ $vehicle->model }}</h3>
                                    <p class="text-[11px] text-slate-400 font-bold mt-1 uppercase tracking-wider">
                                        {{ $vehicle->year }} Edition
                                        @if($vehicle->color)
                                            <span class="mx-1">&bull;</span> {{ $vehicle->color }}
                                        @endif
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="text-2xl font-bold text-blue-600">${{ number_format($vehicle->daily_rate, 0) }}</span>
                                    <span class="block text-[9px] font-bold text-slate-400 uppercase mt-1">/Day</span>
                                    @if($vehicle->weekly_rate)
                                        <span class="block text-[10px] font-bold text-slate-500 mt-0.5">${{ number_format($vehicle->weekly_rate, 0) }}/wk</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <a href="{{ route('vehicles.show', $vehicle) }}"
                                   class="flex-1 text-center py-3.5 rounded-xl bg-slate-50 text-slate-900 font-bold text-xs hover:bg-slate-100 transition-all">
                                    Quick View
                                </a>
                                <a href="{{ route('vehicles.show', $vehicle) }}"
                                   class="flex-1 text-center py-3.5 rounded-xl bg-blue-600 text-white font-bold text-xs hover:bg-blue-700 transition-all shadow-sm shadow-blue-500/20">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 text-center bg-white rounded-3xl border border-dashed border-slate-200">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">No vehicles found</h3>
                        <p class="text-slate-400 text-sm mb-6">Try adjusting your search or filters.</p>
                        <a href="{{ route('vehicles.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 transition-all">
                            Clear Filters
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $vehicles->links() }}
            </div>
        </div>
    </div>
</section>
@endsection
