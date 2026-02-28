@extends('layouts.customer')

@section('title', 'Add Hub - BabiAuto Admin')

@section('content')
<section class="pt-32 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar Navigation -->
            <aside class="w-full lg:w-64 shrink-0">
                <div class="sticky top-32 space-y-6">
                    @include('admin.partials.sidebar')
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 space-y-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Expand <span class="text-blue-600">Network.</span></h1>
                        <p class="text-slate-400 font-bold text-xs uppercase tracking-widest mt-2">Initialize a new deployment hub</p>
                    </div>
                    <a href="{{ route('admin.locations.index') }}" class="px-6 py-3 rounded-xl bg-white border border-slate-200 text-slate-600 font-bold text-xs uppercase tracking-widest hover:bg-slate-50 transition-all flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        <span>Back to Network</span>
                    </a>
                </div>

                <div class="bg-white rounded-[40px] border border-slate-100 shadow-sm p-10">
                    <form action="{{ route('admin.locations.store') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Name -->
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Hub Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-600/20 font-bold text-slate-900 placeholder-slate-300 transition-all"
                                    placeholder="e.g. Abidjan Airport Hub">
                                @error('name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- City -->
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Execution City</label>
                                <input type="text" name="city" value="{{ old('city') }}" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-600/20 font-bold text-slate-900 placeholder-slate-300 transition-all"
                                    placeholder="Abidjan">
                                @error('city') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Country -->
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Country</label>
                                <input type="text" name="country" value="{{ old('country') }}" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-600/20 font-bold text-slate-900 placeholder-slate-300 transition-all"
                                    placeholder="Ivory Coast">
                                @error('country') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Address -->
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Physical Address</label>
                                <input type="text" name="address" value="{{ old('address') }}" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-600/20 font-bold text-slate-900 placeholder-slate-300 transition-all"
                                    placeholder="Rue des Carrossiers, Zone 4">
                                @error('address') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full md:w-auto px-12 py-4 rounded-2xl bg-blue-600 text-white font-black text-xs uppercase tracking-[0.2em] hover:bg-blue-700 shadow-xl shadow-blue-100 transition-all">
                                Deploy Hub Configuration
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
