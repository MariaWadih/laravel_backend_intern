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

<section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="{
            search: '{{ request('search') }}',
            location: '{{ request('location') }}',
            start_date: '{{ request('start_date') }}',
            category: '{{ request('category') }}',
            loading: false,
            async updateSearch() {
                this.loading = true;
                try {
                    const response = await axios.get('{{ route('vehicles.index') }}', {
                        params: {
                            search: this.search,
                            location: this.location,
                            start_date: this.start_date,
                            category: this.category
                        },
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    document.getElementById('vehicle-grid-container').innerHTML = response.data.html;
                    document.getElementById('vehicle-count').innerText = response.data.count;
                    
                    // Update URL without reload
                    const url = new URL(window.location);
                    if(this.search) url.searchParams.set('search', this.search); else url.searchParams.delete('search');
                    if(this.location) url.searchParams.set('location', this.location); else url.searchParams.delete('location');
                    if(this.start_date) url.searchParams.set('start_date', this.start_date); else url.searchParams.delete('start_date');
                    if(this.category) url.searchParams.set('category', this.category); else url.searchParams.delete('category');
                    window.history.pushState({}, '', url);
                } catch (error) {
                    console.error(error);
                } finally {
                    this.loading = false;
                }
            },
            setCategory(id) {
                this.category = id;
                this.updateSearch();
            }
         }">
    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-72 shrink-0">
            <div class="sticky top-28 space-y-8">
                <!-- Search Box -->
                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center">
                        <span>Refine Search</span>
                        <template x-if="loading">
                             <svg class="animate-spin ml-2 h-3 w-3 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </template>
                    </h3>
                    <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-transparent transition-all mb-4">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" x-model="search" @input.debounce.500ms="updateSearch"
                               placeholder="Search brand or model..."
                               class="flex-1 border-none p-0 m-0 bg-transparent focus:ring-0 font-semibold text-slate-900 placeholder:text-slate-400 text-sm leading-none">
                    </div>

                    <!-- Location Filter -->
                    <div class="mb-4">
                        <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1.5 px-1">Location</label>
                        <div class="relative">
                             <select x-model="location" @change="updateSearch"
                                    class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all font-semibold text-slate-900 text-sm appearance-none cursor-pointer">
                                <option value="">All Locations</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                @endforeach
                            </select>
                             <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Date Filter -->
                    <div class="mb-4">
                        <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1.5 px-1">Pick-up Date</label>
                        <input type="date" x-model="start_date" @change="updateSearch"
                               class="w-full bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all font-semibold text-slate-900 text-sm cursor-pointer">
                    </div>
                </div>

                <!-- Categories -->
                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-4">
                        Categories
                    </h3>
                    <div class="space-y-1.5">
                        <button @click="setCategory('')"
                           :class="category == '' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                           class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all text-left">
                            <span class="font-bold text-sm">All Vehicles</span>
                        </button>
                        @foreach($categories as $cat)
                            <button @click="setCategory('{{ $cat->id }}')"
                               :class="category == '{{ $cat->id }}' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-500 hover:bg-slate-50'"
                               class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all text-left">
                                <span class="font-bold text-sm">{{ $cat->name }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

            </div>
        </aside>

        <!-- Vehicle Grid -->
        <div class="flex-1">
            <div class="flex items-center justify-between mb-8">
                <p class="text-sm text-slate-500 font-semibold">
                    <span class="font-black text-slate-900" id="vehicle-count">{{ $vehicles->total() }}</span> vehicles found
                </p>
            </div>

            <div id="vehicle-grid-container" :class="loading ? 'opacity-50 pointer-events-none transition-opacity' : 'transition-opacity'">
                @include('vehicles.partials.vehicle-grid')
            </div>
        </div>
    </div>
</section>
@endsection
