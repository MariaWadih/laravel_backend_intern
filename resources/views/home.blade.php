@extends('layouts.customer')

@section('content')
<!-- Hero Section -->
<section class="relative h-[85vh] flex items-center overflow-hidden pt-20">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-linear-to-r from-white via-white/70 to-transparent z-10"></div>
        <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&q=80&w=2070" 
             class="w-full h-full object-cover object-center" 
             alt="Luxury Car">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        <div class="max-w-2xl">
            <span class="inline-flex items-center space-x-2 py-1.5 px-4 rounded-full bg-blue-50 text-blue-600 font-bold text-[10px] uppercase tracking-wider mb-6">
                Premium Fleet Available
            </span>
            
            <h1 class="text-5xl md:text-6xl font-bold text-slate-900 leading-tight mb-6 tracking-tight">
                Elevate Your <br> <span class="text-blue-600">Journey.</span>
            </h1>
            
            <p class="text-lg text-slate-600 mb-10 max-w-lg leading-relaxed font-medium">
                Discover unparalleled luxury and performance. BabiAuto offers a curated selection of world-class vehicles.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="#featured" class="px-8 py-4 rounded-xl bg-slate-900 text-white font-bold hover:bg-blue-600 transition-all text-center">
                    Explore Fleet
                </a>
                <a href="{{ route('vehicles.index') }}" class="px-8 py-4 rounded-xl bg-white border border-slate-200 text-slate-900 font-bold hover:bg-slate-50 transition-all text-center">
                    Browse All
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Professional Search Bar -->
<div class="max-w-5xl mx-auto px-4 relative z-30" style="margin-top: 32px;"
     x-data="{
        search: '',
        location: '',
        start_date: '',
        loading: false,
        async updateSearch() {
            this.loading = true;
            try {
                const response = await axios.get('{{ route('vehicles.index') }}', {
                    params: {
                        search: this.search,
                        location: this.location,
                        start_date: this.start_date
                    },
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                document.getElementById('vehicle-results').innerHTML = response.data.html;
                document.getElementById('search-results-header').classList.remove('hidden');
                document.getElementById('featured-header').classList.add('hidden');
                // Scroll to results if needed
                if(this.search || this.location || this.start_date) {
                    window.scrollTo({ top: document.getElementById('vehicle-results').offsetTop - 100, behavior: 'smooth' });
                }
            } catch (error) {
                console.error(error);
            } finally {
                this.loading = false;
            }
        }
     }">
    <form action="{{ route('vehicles.index') }}" method="GET"
          @submit.prevent="updateSearch"
          class="bg-white rounded-2xl shadow-[0_8px_40px_rgba(0,0,0,0.12)] border border-slate-100 overflow-hidden">
        <div class="flex flex-col md:flex-row divide-y md:divide-y-0 md:divide-x divide-slate-100">

            <!-- Search Car -->
            <div class="flex items-center gap-3 px-6 py-5 flex-grow min-w-0">
                <div class="shrink-0 text-blue-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 mb-1">What are you looking for?</p>
                    <input type="text" name="search" x-model="search" @input.debounce.500ms="updateSearch"
                           placeholder="Search brand or model (e.g. BMW, SUV...)"
                           class="w-full border-none p-0 m-0 focus:ring-0 bg-transparent font-semibold text-slate-900 placeholder:text-slate-300 text-sm leading-none">
                </div>
            </div>

            <!-- Location -->
            <div class="flex items-center gap-3 px-6 py-5 flex-1 min-w-0">
                <div class="shrink-0 text-blue-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 mb-1">Location</p>
                    <select name="location" x-model="location" @change="updateSearch"
                            class="w-full border-none p-0 m-0 focus:ring-0 bg-transparent font-semibold text-slate-900 appearance-none cursor-pointer text-sm leading-none">
                        <option value="">All Locations</option>
                        @foreach(\App\Models\Location::all() as $location)
                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Pick-up Date -->
            <div class="flex items-center gap-3 px-6 py-5 flex-1 min-w-0">
                <div class="shrink-0 text-blue-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 mb-1">Pick-up Date</p>
                    <input type="text" onfocus="(this.type='date')" name="start_date" x-model="start_date" @change="updateSearch"
                           placeholder="Select date"
                           class="w-full border-none p-0 m-0 focus:ring-0 bg-transparent font-semibold text-slate-900 placeholder:text-slate-300 text-sm leading-none cursor-pointer">
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center px-4 py-3 md:py-0">
                <button type="submit"
                        class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-bold text-sm uppercase tracking-wider transition-all shadow-md shadow-blue-500/20 flex items-center justify-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!loading">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" x-show="loading">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="loading ? 'Searching...' : 'Find Car'"></span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Featured Vehicles -->
<section id="featured" class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12">
            <div id="featured-header">
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Featured Fleet</h2>
                <p class="text-slate-500 text-sm mt-2">Handpicked selection of our finest models.</p>
            </div>
            <div id="search-results-header" class="hidden">
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Search Results</h2>
                <p class="text-slate-500 text-sm mt-2">Available vehicles matching your criteria.</p>
            </div>
            <a href="{{ route('vehicles.index') }}" class="text-sm font-bold text-blue-600 hover:underline">View all cars &rarr;</a>
        </div>

        <div id="vehicle-results">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredVehicles as $vehicle)
                    <div class="group bg-white rounded-3xl overflow-hidden border border-slate-100 hover:shadow-lg transition-all">
                        <div class="relative h-64 overflow-hidden">
                            @php
                                $homeImgSrc = $vehicle->image_url
                                    ? (str_starts_with($vehicle->image_url, 'http') ? $vehicle->image_url : asset($vehicle->image_url))
                                    : 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=1000';
                            @endphp
                            <img src="{{ $homeImgSrc }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                 alt="{{ $vehicle->make }} {{ $vehicle->model }}">
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 rounded-lg bg-white/90 backdrop-blur-sm text-slate-900 font-bold text-[10px] uppercase">
                                    {{ $vehicle->category->name }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-xl font-bold text-slate-900 leading-none">{{ $vehicle->make }} {{ $vehicle->model }}</h3>
                                    <p class="text-xs text-slate-400 font-bold mt-2 uppercase tracking-wider">{{ $vehicle->year }} Edition</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-2xl font-bold text-blue-600">${{ number_format($vehicle->daily_rate, 0) }}</span>
                                    <span class="block text-[9px] font-bold text-slate-400 uppercase leading-none mt-1">/Day</span>
                                </div>
                            </div>
                            
                            <div class="flex gap-3">
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="flex-1 text-center py-4 rounded-xl bg-slate-50 text-slate-900 font-bold text-sm hover:bg-slate-900 hover:text-white transition-all">
                                    View Details
                                </a>
                                @php
                                    $homeBookParams = [
                                        'start_date' => request('start_date'),
                                        'location_id' => request('location')
                                    ];
                                    $homeBookUrl = route('vehicles.show', $vehicle) . '?' . http_build_query($homeBookParams) . '#booking-form';
                                @endphp
                                <a href="{{ $homeBookUrl }}" class="flex-1 text-center py-4 rounded-xl bg-blue-600 text-white font-bold text-sm hover:bg-blue-700 transition-all shadow-md shadow-blue-500/20">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Luxury Features -->
<section id="corporate" class="py-24 bg-slate-900 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="space-y-8">
                <h2 class="text-4xl font-bold leading-tight tracking-tight">Experience Excellence <br> on Every Mile.</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <div class="h-12 w-12 bg-blue-600/20 rounded-xl flex items-center justify-center text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold">Insurance</h4>
                        <p class="text-sm text-slate-400">Full tailored protection for total peace of mind.</p>
                    </div>
                    <div class="space-y-3">
                        <div class="h-12 w-12 bg-blue-600/20 rounded-xl flex items-center justify-center text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold">24/7 Support</h4>
                        <p class="text-sm text-slate-400">Our team is available whenever you need assistance.</p>
                    </div>
                </div>
            </div>
            
            <div class="relative hidden lg:block">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&q=80&w=1000" 
                     class="rounded-3xl border border-white/10 shadow-2xl" 
                     alt="Premium Service">
            </div>
        </div>
    </div>
</section>
@endsection
