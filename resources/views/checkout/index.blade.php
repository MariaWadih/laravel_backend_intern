@extends('layouts.customer')

@section('title', 'Your Selection — BabiAuto')

@section('content')
<div class="min-h-screen bg-[#F9FAFB] pt-28 pb-20">
    <div class="max-w-6xl mx-auto px-6 lg:px-12">
        
        <!-- Page Header -->
        <div class="mb-10 text-center lg:text-left">
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight leading-none">Your Selection</h1>
        </div>

        @if(isset($cart) && count($cart) > 0)
            <div class="flex flex-col lg:flex-row gap-12 items-start">
                
                <!-- Left: Items Section -->
                <div class="flex-1 w-full space-y-6">
                    <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 overflow-hidden">
                        <!-- Card Header -->
                        <div class="px-8 py-5 flex justify-between items-center border-b border-slate-100">
                            <div class="flex items-center gap-4">
                                <h2 class="text-xl font-bold text-slate-900 tracking-tight">Selected Units</h2>
                            </div>
                            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Clear your entire selection?')">
                                @csrf
                                <button type="submit" class="text-xs font-bold text-slate-400 hover:text-red-500 transition-all uppercase tracking-widest" title="Clear All">
                                    Clear Selection
                                </button>
                            </form>
                        </div>


                        <!-- Items List -->
                        <div class="divide-y divide-slate-100">
                            @foreach($cart as $id => $details)
                                <div class="px-8 py-8 flex flex-col md:flex-row items-center gap-8 group">
                                    <!-- Image -->
                                    <div class="w-32 h-24 rounded-2xl overflow-hidden bg-slate-50 border border-slate-100 flex-shrink-0">
                                        <img src="{{ $details['image'] }}" class="w-full h-full object-cover" alt="{{ $details['name'] }}">
                                    </div>
                                    
                                    <!-- Info -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-bold text-slate-900 mb-1">{{ $details['name'] }}</h3>
                                        <div class="flex flex-wrap gap-4 text-xs font-medium text-slate-400">
                                            <span class="flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                                {{ $details['location_name'] ?? 'Main Terminal' }}
                                            </span>
                                            <span class="flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                {{ $details['days'] }} {{ Str::plural('Day', $details['days']) }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Price & Controls -->
                                    <div class="flex items-center gap-8">
                                        <div class="text-right">
                                            <p class="text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-0.5">Rate</p>
                                            <span class="text-base font-bold text-slate-900">${{ number_format($details['price'], 0) }}</span>
                                        </div>

                                        <div class="flex items-center bg-slate-50 rounded-full p-1 border border-slate-100">
                                            <button onclick="updateCart('{{ $id }}', {{ $details['days'] - 1 }})" class="w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all font-bold group-hover:shadow border border-slate-50">-</button>
                                            <span class="w-8 text-center text-sm font-bold text-slate-900">{{ $details['days'] }}</span>
                                            <button onclick="updateCart('{{ $id }}', {{ $details['days'] + 1 }})" class="w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all font-bold group-hover:shadow border border-slate-50">+</button>
                                        </div>

                                        <div class="text-right min-w-[80px]">
                                            <p class="text-[10px] font-bold text-slate-300 uppercase tracking-widest mb-0.5">Total</p>
                                            <span class="text-lg font-bold text-slate-950">${{ number_format(($details['price'] + $details['insurance_price']) * $details['quantity'] * $details['days'], 0) }}</span>
                                        </div>

                                        <button onclick="removeFromCart('{{ $id }}')" class="text-slate-300 hover:text-red-500 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right: Summary Section -->
                <div class="w-full lg:w-[380px] lg:sticky lg:top-32">
                    <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 p-8">
                        <h2 class="text-xl font-bold text-slate-900 mb-8 tracking-tight">Summary</h2>
                        
                        <div class="space-y-7 mb-12">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400 font-medium text-sm tracking-wide">Total Selection</span>
                                <span class="text-slate-900 font-black">{{ count($cart) }} Items</span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400 font-medium text-sm tracking-wide">Standard Rate Total</span>
                                <span class="text-slate-900 font-black">${{ number_format($total, 2) }}</span>
                            </div>

                            <div class="flex justify-between items-center pb-8 border-b border-slate-100">
                                <span class="text-slate-400 font-medium text-sm tracking-wide">Protection & Service</span>
                                 <div class="flex flex-col items-end">
                                    <span class="text-slate-900 font-bold text-xs uppercase tracking-widest leading-none">Included</span>
                                </div>
                            </div>

                            <!-- Final Total -->
                            <div class="pt-6 flex justify-between items-center">
                                <span class="text-slate-900 font-bold uppercase text-[11px] tracking-[0.2em]">Total Amount Due</span>
                                <span class="text-3xl font-bold text-slate-900 tabular-nums">
                                    ${{ number_format($total, 0) }}
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('checkout.details') }}" class="w-full py-5 bg-slate-900 hover:bg-blue-600 text-white font-bold rounded-xl text-center flex items-center justify-center transition-all active:scale-[0.98] text-xs uppercase tracking-widest">
                            Checkout
                        </a>

                    </div>
                    
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-[32px] border border-slate-100 pt-20 pb-20 px-8 text-center shadow-2xl shadow-slate-200/40 max-w-lg mx-auto relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6 text-slate-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-3 tracking-tight">Your selection is empty</h2>
                    <p class="text-slate-400 text-base mb-8 max-w-xs mx-auto">Explore our elite fleet to find the perfect vehicle for your next journey.</p>
                    <a href="{{ route('vehicles.index') }}" class="px-8 py-3.5 bg-slate-900 text-white font-bold rounded-xl hover:bg-blue-600 transition-all active:scale-[0.98] inline-block uppercase tracking-[0.2em] text-[10px]">
                        Browse Fleet
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

@push('styles')
<script type="text/javascript">
    function updateCart(id, quantity) {
        if(quantity < 1) return;
        fetch("{{ route('cart.update') }}", {
            method: "PATCH",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
            body: JSON.stringify({ id: id, quantity: quantity })
        }).then(() => window.location.reload());
    }

    function removeFromCart(id) {
        if(confirm("Remove this premium vehicle from your selection?")) {
            fetch("{{ route('cart.remove') }}", {
                method: "DELETE",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                body: JSON.stringify({ id: id })
            }).then(() => window.location.reload());
        }
    }
</script>
@endpush
@endsection
