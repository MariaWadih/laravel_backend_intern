@extends('layouts.customer')

@section('title', $vehicle->make . ' ' . $vehicle->model)

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-20">
    <div class="mb-8">
        <a href="{{ route('vehicles.index') }}" class="inline-flex items-center text-slate-400 font-bold text-xs uppercase tracking-wider hover:text-blue-600 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Fleet
        </a>
    </div>

    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Left Side: Main Info -->
        <div class="flex-1">
            <div class="rounded-3xl overflow-hidden bg-slate-100 mb-10 shadow-sm">
                <img src="{{ $vehicle->formatted_image_url }}"
                     class="w-full h-full object-cover aspect-video"
                     alt="{{ $vehicle->make }} {{ $vehicle->model }}">
            </div>

            <div class="mb-10">
                <div class="flex items-center space-x-3 mb-4">
                    <span class="px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-[10px] uppercase tracking-wider">{{ $vehicle->category->name }}</span>
                    <span class="px-3 py-1 rounded-lg bg-slate-50 text-slate-500 font-bold text-[10px] uppercase tracking-wider">{{ $vehicle->year }} Heritage</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-slate-900 tracking-tight mb-4">
                    {{ $vehicle->make }} {{ $vehicle->model }}
                </h1>
                <p class="text-slate-500 text-lg leading-relaxed max-w-2xl font-medium">
                    {{ $vehicle->description ?? $vehicle->category->description . '. Every aspect of this vehicle is maintained to the highest standards.' }}
                </p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-10 border-y border-slate-100 py-8">
                <div class="space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Exterior</span>
                    <p class="font-bold text-slate-900">{{ $vehicle->color ?? 'Classic' }}</p>
                </div>
                <div class="space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Daily Rate</span>
                    <p class="text-xl font-black text-blue-600 tracking-tight">${{ number_format($vehicle->daily_rate, 0) }}</p>
                </div>
                <div class="space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Weekly</span>
                    <p class="font-bold text-slate-900 italic">${{ $vehicle->weekly_rate ? '$' . number_format($vehicle->weekly_rate, 0) : '—' }}</p>
                </div>
                <div class="space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Monthly</span>
                    <p class="font-bold text-slate-900 italic">${{ $vehicle->monthly_rate ? '$' . number_format($vehicle->monthly_rate, 0) : '—' }}</p>
                </div>
                <div class="space-y-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Registry</span>
                    <p class="font-bold text-slate-900">{{ $vehicle->plate_number }}</p>
                </div>
            </div>

            <div class="space-y-8">
                <h3 class="text-xl font-bold text-slate-900">Vehicle Features</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                    @foreach(['Acoustic Surround', 'GPS Navigation', '360° Vision System', 'Autonomous Cruise'] as $feature)
                        <div class="flex items-center space-x-3 text-slate-500">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-sm font-semibold">{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Side: Booking Form -->
        <div class="w-full lg:w-[400px]">
            <div class="bg-white rounded-3xl shadow-lg border border-slate-100 p-10 sticky top-28" 
                 x-data="{ 
                    startDate: '', 
                    endDate: '', 
                    dailyRate: {{ $vehicle->daily_rate }}, 
                    insurancePrice: 0,
                    calculateDays() {
                        if(!this.startDate || !this.endDate) return 1;
                        const start = new Date(this.startDate);
                        const end = new Date(this.endDate);
                        const diff = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                        return diff > 0 ? diff : 1;
                    }
                 }">
                <h3 class="text-xl font-bold text-slate-900 mb-8 tracking-tight">Booking Info</h3>
                
                <form action="{{ route('cart.add', $vehicle) }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase text-slate-400 ml-1">Pickup Location</label>
                            <select name="pickup_location_id" required class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 appearance-none @error('pickup_location_id') ring-2 ring-red-500 @enderror">
                                @foreach(\App\Models\Location::all() as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </select>
                            @error('pickup_location_id') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase text-slate-400 ml-1">Return Location</label>
                            <select name="return_location_id" required class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 appearance-none @error('return_location_id') ring-2 ring-red-500 @enderror">
                                @foreach(\App\Models\Location::all() as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
                                @endforeach
                            </select>
                            @error('return_location_id') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase text-slate-400 ml-1">Departure</label>
                            <input type="date" name="start_date" required x-model="startDate" class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 @error('start_date') ring-2 ring-red-500 @enderror">
                            @error('start_date') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase text-slate-400 ml-1">Return</label>
                            <input type="date" name="end_date" required x-model="endDate" class="w-full p-4 bg-slate-50 border-none rounded-2xl font-bold text-slate-900 focus:ring-2 focus:ring-blue-500 @error('end_date') ring-2 ring-red-500 @enderror">
                            @error('end_date') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between ml-1">
                            <label class="text-[10px] font-bold uppercase text-slate-400">Insurance Plan</label>
                            <button type="button" @click="insurancePrice = 0; $refs.insuranceRadio0.checked = true" class="text-[9px] font-bold text-blue-600 uppercase hover:underline">Clear</button>
                        </div>
                        <div class="space-y-2">
                            <!-- Hidden None option to allow unchecking visible ones -->
                            <input type="radio" name="insurance_plan_id" value="" x-ref="insuranceRadio0" class="hidden" checked @change="insurancePrice = 0">
                            
                            @foreach(\App\Models\InsurancePlan::all() as $plan)
                                <label class="flex items-center justify-between p-4 rounded-2xl border border-slate-50 bg-slate-50 cursor-pointer hover:bg-white hover:border-blue-100 transition-all group" :class="insurancePrice == {{ $plan->price_per_day }} ? 'ring-2 ring-blue-500 bg-white border-white' : ''">
                                    <div class="flex items-center">
                                        <input type="radio" name="insurance_plan_id" value="{{ $plan->id }}" @change="insurancePrice = {{ $plan->price_per_day }}" class="w-5 h-5 text-blue-600 focus:ring-blue-500 border-slate-200">
                                        <div class="ml-3">
                                            <span class="font-bold text-slate-900 block leading-none text-xs">{{ $plan->name }}</span>
                                        </div>
                                    </div>
                                    <span class="font-bold text-blue-600 text-xs">+${{ $plan->price_per_day }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-50">
                        <div class="flex justify-between items-baseline">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-slate-900">Total Price</span>
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider" x-text="calculateDays() + ' day(s) selected'"></span>
                            </div>
                            <span class="text-3xl font-bold text-blue-600 tracking-tight" x-text="'$' + ( (dailyRate + insurancePrice) * calculateDays() ).toLocaleString()"></span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-5 rounded-2xl bg-slate-900 text-white font-bold text-lg hover:bg-blue-600 transition-all active:scale-95 duration-300 shadow-md">
                        Add to Selection
                    </button>
                    
                    <div class="flex items-center justify-center space-x-2 text-slate-400 mt-4">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span class="text-[9px] font-bold uppercase tracking-wider">Secure Checkout</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
