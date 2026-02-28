@extends('layouts.customer')

@section('title', 'Contact Us - BabiAuto')

@section('content')
<section class="relative pt-32 pb-24 bg-slate-950 overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-blue-600/10 to-transparent"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-600/5 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-20 items-center">
            
            <!-- Content -->
            <div>
                <h1 class="text-5xl font-black text-white mb-8 tracking-tighter leading-none">
                    Let's Start Your <br/>
                    <span class="text-blue-500">Elite Journey.</span>
                </h1>
                <p class="text-slate-400 text-lg font-medium leading-relaxed mb-12 max-w-md">
                    Whether it's a specific vehicle sourcing or a long-term corporate partnership, our elite team is ready to assist you.
                </p>

                <div class="space-y-10">
                    <div class="flex items-start gap-6">
                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-blue-500 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-white font-bold mb-1">Email Us</h4>
                            <p class="text-slate-400 font-medium">concierge@babiauto.com</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-6">
                        <div class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-blue-500 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-white font-bold mb-1">Visit Our Lounge</h4>
                            <p class="text-slate-400 font-medium">Plateau, Abidjan, Côte d'Ivoire</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 p-10 lg:p-12 rounded-[40px] shadow-2xl">
                <form action="{{ route('contact.send') }}" method="POST" class="space-y-8">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="text-[10px] font-bold text-white uppercase tracking-[0.2em] ml-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" 
                                   class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white font-medium focus:border-blue-500 focus:bg-white/10 transition-all outline-none" required>
                            @error('name') <p class="text-red-500 text-[10px] mt-1 ml-2 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-bold text-white uppercase tracking-[0.2em] ml-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" 
                                   class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white font-medium focus:border-blue-500 focus:bg-white/10 transition-all outline-none" required>
                            @error('email') <p class="text-red-500 text-[10px] mt-1 ml-2 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="text-[10px] font-bold text-white uppercase tracking-[0.2em] ml-2">Subject</label>
                        <select name="subject" class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white font-medium focus:border-blue-500 focus:bg-white/10 transition-all outline-none appearance-none" required>
                            <option value="VIP Sourcing Inquiry" class="bg-slate-900" {{ old('subject') == 'VIP Sourcing Inquiry' ? 'selected' : '' }}>VIP Sourcing Inquiry</option>
                            <option value="Corporate Partnership" class="bg-slate-900" {{ old('subject') == 'Corporate Partnership' ? 'selected' : '' }}>Corporate Partnership</option>
                            <option value="General Support" class="bg-slate-900" {{ old('subject') == 'General Support' ? 'selected' : '' }}>General Support</option>
                        </select>
                        @error('subject') <p class="text-red-500 text-[10px] mt-1 ml-2 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-3">
                        <label class="text-[10px] font-bold text-white uppercase tracking-[0.2em] ml-2">Your Message</label>
                        <textarea name="message" rows="4" placeholder="Tell us about your requirements..." 
                                  class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-white font-medium focus:border-blue-500 focus:bg-white/10 transition-all outline-none resize-none" required>{{ old('message') }}</textarea>
                        @error('message') <p class="text-red-500 text-[10px] mt-1 ml-2 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full py-5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl transition-all active:scale-[0.98] uppercase tracking-[0.2em] text-xs">
                        Send Inquiry
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>
@endsection
