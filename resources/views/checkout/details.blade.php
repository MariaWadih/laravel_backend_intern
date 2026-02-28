@extends('layouts.customer')

@section('title', 'Finalize Booking - BabiAuto')

@section('content')
<section class="pt-32 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Progress Indicator -->
        <div class="mb-12 max-w-2xl mx-auto">
            <div class="flex items-center justify-between relative">
                <div class="absolute top-1/2 left-0 w-full h-0.5 bg-slate-200 -translate-y-1/2 z-0"></div>
                <div class="absolute top-1/2 left-0 w-1/2 h-0.5 bg-blue-600 -translate-y-1/2 z-0"></div>
                
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-lg shadow-blue-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-blue-600 mt-2 bg-slate-50 px-2">Review</span>
                </div>
                
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-lg shadow-blue-200 ring-4 ring-white">
                        <span class="text-sm font-bold">2</span>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-blue-600 mt-2 bg-slate-50 px-2">Payment</span>
                </div>
                
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-white border-2 border-slate-200 text-slate-400 flex items-center justify-center">
                        <span class="text-sm font-bold">3</span>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mt-2 bg-slate-50 px-2">Confirm</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Left Side: Form -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-[48px] p-8 shadow-xl shadow-slate-200/50 border border-slate-100">
                    <div class="mb-8">
                        <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Payment <span class="text-blue-600">Verification</span></h1>
                        <p class="text-slate-500 mt-2 text-sm">Please finalize your details and upload your transfer receipt.</p>
                    </div>

                    <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        
                        <div class="space-y-6">
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Contact Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-slate-500 ml-1 uppercase">Full Name</label>
                                    <input type="text" name="full_name" value="{{ old('full_name', auth()->user()->name) }}" 
                                           class="w-full px-5 py-3 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-600 focus:bg-white focus:ring-0 transition-all text-slate-900 font-medium placeholder:text-slate-300" 
                                           placeholder="e.g. John Doe" required>
                                    @error('full_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                
                                <div class="space-y-2">
                                    <label class="text-xs font-bold text-slate-500 ml-1 uppercase">Phone Number</label>
                                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" 
                                           class="w-full px-5 py-3 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-600 focus:bg-white focus:ring-0 transition-all text-slate-900 font-medium placeholder:text-slate-300" 
                                           placeholder="e.g. +123 456 789" required>
                                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-500 ml-1 uppercase">Residential Address</label>
                                <textarea name="address" rows="3" 
                                          class="w-full px-5 py-3 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-600 focus:bg-white focus:ring-0 transition-all text-slate-900 font-medium placeholder:text-slate-300 resize-none" 
                                          placeholder="Where should we reach you?" required>{{ old('address') }}</textarea>
                                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-4 space-y-6">
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Payment Evidence</h3>
                            <div class="space-y-4">
                                <div class="relative group">
                                    <input type="file" name="receipt" id="receipt" class="hidden" accept="image/*,.pdf" required onchange="updateFileName(this)">
                                    <label for="receipt" class="flex flex-col items-center justify-center w-full min-h-[160px] rounded-[32px] border-2 border-dashed border-slate-200 bg-slate-50 hover:bg-white hover:border-blue-600 transition-all cursor-pointer group shadow-sm">
                                        <div class="flex flex-col items-center justify-center p-6 text-center" id="upload-placeholder">
                                            <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-4 group-hover:scale-110 transition-transform ring-1 ring-slate-100">
                                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                            </div>
                                            <p class="text-base font-bold text-slate-900" id="file-name">Click or drag to upload receipt</p>
                                            <p class="text-xs text-slate-400 mt-2 max-w-[200px]">Securely upload your bank transfer confirmation (JPG, PNG or PDF)</p>
                                        </div>
                                    </label>
                                </div>
                                @error('receipt') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full py-4 rounded-[24px] bg-slate-900 text-white font-bold text-lg hover:bg-blue-600 hover:shadow-2xl hover:shadow-blue-200 transition-all active:scale-[0.98] duration-300 flex items-center justify-center gap-2">
                                Complete Reservation
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                            <p class="text-center text-[10px] text-slate-400 uppercase tracking-widest mt-4 font-bold flex items-center justify-center gap-2">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                                Encrypted Secure Transaction
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Side: Order Summary -->
            <div class="lg:col-span-4 space-y-8 sticky top-32">
                <!-- Summary Card -->
                <div class="bg-white rounded-[40px] p-8 border border-slate-100 shadow-xl shadow-slate-200/50">
                    <h2 class="text-sm font-bold text-slate-400 uppercase tracking-[0.2em] mb-4 italic">Review Order</h2>
                    
                    <div class="space-y-6 mb-8">
                        @foreach($cart as $item)
                        <div class="flex items-start gap-4 p-2 rounded-2xl bg-slate-50/50 border border-slate-100/50">
                            <div class="w-14 h-14 rounded-xl bg-white overflow-hidden shrink-0 shadow-sm border border-slate-100">
                                <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=2070" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0 pt-1">
                                <h4 class="text-sm font-bold text-slate-900 truncate leading-tight">{{ $item['name'] }}</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[9px] px-1.5 py-0.5 rounded-md bg-blue-100 text-blue-700 font-extrabold uppercase">{{ $item['days'] }}D</span>
                                    <span class="text-[9px] px-1.5 py-0.5 rounded-md bg-slate-200 text-slate-600 font-extrabold uppercase">x{{ $item['quantity'] }}</span>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-slate-900 pt-1">${{ number_format(($item['price'] + $item['insurance_price']) * $item['quantity'] * $item['days'], 0) }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="space-y-4 pt-6 border-t border-slate-100">
                        <div class="flex justify-between text-xs font-medium">
                            <span class="text-slate-400">Main Fleet Rental</span>
                            <span class="text-slate-900 font-bold">${{ number_format($subtotal, 0) }}</span>
                        </div>
                        <div class="flex justify-between text-xs font-medium">
                            <span class="text-slate-400">Total Insurance Coverage</span>
                            <span class="text-slate-900 font-bold">${{ number_format($insurance_total, 0) }}</span>
                        </div>
                        <div class="pt-4 flex justify-between items-end">
                            <span class="text-slate-900 font-black uppercase text-[10px] tracking-widest">Grand Total</span>
                            <span class="text-3xl font-black text-blue-600 tracking-tighter">${{ number_format($total, 0) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Bank Info Card -->
                <div class="bg-slate-900 rounded-[32px] p-6 text-white shadow-xl shadow-slate-200">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="font-bold text-lg">Bank Transfer</h3>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Account Name</span>
                            <span class="text-sm font-bold">BabiAuto Services LTD</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Bank</span>
                                <span class="text-sm font-bold">GTBank</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Account #</span>
                                <span class="text-sm font-bold font-mono tracking-wider text-blue-400">1234567890</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-white/10">
                        <p class="text-[10px] leading-relaxed text-slate-400 italic font-medium">
                            Please ensure the transfer amount matches the grand total exactly to avoid delays in verification.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function updateFileName(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);
            
            document.getElementById('file-name').innerHTML = `<span class="text-blue-600">${fileName}</span> <span class="text-slate-400 text-[10px]">(${fileSize}MB)</span>`;
            
            const label = document.querySelector('label[for="receipt"]');
            label.classList.remove('bg-slate-50', 'border-slate-200');
            label.classList.add('bg-white', 'border-blue-600', 'shadow-blue-100');
        }
    }
</script>
@endsection
