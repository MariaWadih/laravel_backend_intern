<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($vehicles as $vehicle)
        <div class="group bg-white rounded-3xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 p-2 sm:p-4">
            <div class="relative h-64 overflow-hidden rounded-2xl">
                @php
                    $gridImgSrc = $vehicle->image_url
                        ? (str_starts_with($vehicle->image_url, 'http') ? $vehicle->image_url : asset($vehicle->image_url))
                        : 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=1000';
                @endphp
                <img src="{{ $gridImgSrc }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                     alt="{{ $vehicle->make }} {{ $vehicle->model }}">
                <div class="absolute top-4 left-4">
                    <span class="px-3 py-1 bg-white/90 backdrop-blur-sm rounded-lg text-slate-900 font-bold text-[10px] uppercase shadow-sm">
                        {{ $vehicle->category->name }}
                    </span>
                </div>
                @if($vehicle->location)
                    <div class="absolute bottom-4 left-4">
                        <span class="px-2 py-0.5 bg-blue-600/80 backdrop-blur-sm rounded-md text-white font-bold text-[9px] uppercase shadow-sm flex items-center gap-1">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            {{ $vehicle->location->name }}
                        </span>
                    </div>
                @endif
            </div>
            
            <div class="p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900 leading-none tracking-tight">{{ $vehicle->make }} {{ $vehicle->model }}</h3>
                        <p class="text-[10px] text-slate-400 font-bold mt-2 uppercase tracking-widest">{{ $vehicle->year }} Edition</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-blue-600">${{ number_format($vehicle->daily_rate, 0) }}</span>
                        <span class="block text-[9px] font-bold text-slate-400 uppercase leading-none mt-1">/Day</span>
                    </div>
                </div>
                
                <div class="flex gap-3 mt-4">
                    <a href="{{ route('vehicles.show', $vehicle) }}" class="flex-1 text-center py-4 rounded-xl bg-slate-50 text-slate-900 font-bold text-xs hover:bg-slate-900 hover:text-white transition-all">
                        View Details
                    </a>
                    @php
                        $bookParams = [
                            'start_date' => request('start_date'),
                            'location_id' => request('location')
                        ];
                        $bookUrl = route('vehicles.show', $vehicle) . '?' . http_build_query($bookParams) . '#booking-form';
                    @endphp
                    <a href="{{ $bookUrl }}" class="flex-1 text-center py-4 rounded-xl bg-blue-600 text-white font-bold text-xs hover:bg-blue-700 transition-all shadow-[0_4px_20px_rgba(37,99,235,0.2)]">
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
            <template x-if="true">
                <button @click="search = ''; location = ''; start_date = ''; category = ''; updateSearch()"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 transition-all">
                    Reset All Filters
                </button>
            </template>
        </div>
    @endforelse
</div>

@if($vehicles->hasPages())
    <div class="mt-12">
        {{ $vehicles->links() }}
    </div>
@endif
