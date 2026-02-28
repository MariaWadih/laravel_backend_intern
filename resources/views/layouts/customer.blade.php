<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'BabiAuto - Premium Car Rental & Elite Automotive Services')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white text-slate-900 overflow-x-hidden antialiased font-sans">
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-2xl border-b border-slate-100/50" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center transition-all duration-300"
     :class="scrolled ? 'h-14' : 'h-20'">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="text-2xl font-black tracking-tighter group flex items-center space-x-2">
                        <div class="bg-blue-600 p-1.5 rounded-lg rotate-12 group-hover:rotate-0 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span class="text-slate-900">Babi<span class="text-blue-600">Auto</span></span>
                    </a>
                </div>
                
                <div class="hidden lg:flex items-center space-x-10">
                    <a href="{{ route('home') }}" class="text-sm font-bold uppercase tracking-widest {{ request()->routeIs('home') ? 'text-blue-600' : 'text-slate-500 hover:text-blue-600' }} transition-colors relative group">
                        <span>Home</span>
                        <span class="absolute -bottom-1 left-0 {{ request()->routeIs('home') ? 'w-full' : 'w-0' }} h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('vehicles.index') }}" class="text-sm font-bold uppercase tracking-widest {{ request()->routeIs('vehicles.index') ? 'text-blue-600' : 'text-slate-500 hover:text-blue-600' }} transition-colors relative group">
                        <span>Fleet</span>
                        <span class="absolute -bottom-1 left-0 {{ request()->routeIs('vehicles.index') ? 'w-full' : 'w-0' }} h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="{{ route('home') }}#corporate" class="text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-blue-600 transition-colors relative group">
                        <span>Corporate</span>
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                </div>

                <div class="flex items-center space-x-6">
                    <!-- Cart Indicator -->
                    <a href="{{ route('cart.index') }}" class="relative group p-2 rounded-xl hover:bg-slate-50 transition-all">
                        <svg class="w-6 h-6 text-slate-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        @php
                            $cartCount = Auth::check() 
                                ? \App\Models\CartItem::where('user_id', Auth::id())->count() 
                                : (session('cart') ? count(session('cart')) : 0);
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 h-5 w-5 bg-blue-600 text-white text-[10px] font-black flex items-center justify-center rounded-full shadow-lg border-2 border-white ring-2 ring-blue-100/50">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="flex items-center space-x-3 p-1.5 pl-4 rounded-2xl bg-slate-50 hover:bg-slate-100 border border-slate-100 transition-all">
                                <div class="flex flex-col items-end hidden md:flex">
                                    <span class="text-xs font-black text-slate-900 leading-none mb-0.5">{{ auth()->user()->name }}</span>
                                    <span class="text-[9px] font-bold text-blue-600 uppercase tracking-widest">Elite Member</span>
                                </div>
                                <div class="h-10 w-10 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center text-white text-sm font-black shadow-lg">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                                 class="absolute right-0 mt-4 w-64 bg-white rounded-[32px] shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-slate-100 p-3 z-50 overflow-hidden" 
                                 style="display: none;">
                                
                                <div class="px-5 py-4 bg-slate-50 rounded-[24px] mb-2">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Authenticated as</p>
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                <div class="space-y-1">
                                    <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-5 py-3 rounded-2xl text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-all group">
                                        <div class="p-2 rounded-lg bg-white shadow-xs group-hover:bg-blue-100 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        </div>
                                        <span class="font-bold text-sm">Member Profile</span>
                                    </a>

                                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-5 py-3 rounded-2xl text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-all group">
                                        <div class="p-2 rounded-lg bg-white shadow-xs group-hover:bg-blue-100 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                        </div>
                                        <span class="font-bold text-sm">Reservations</span>
                                    </a>

                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-5 py-3 rounded-2xl text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-all group">
                                            <div class="p-2 rounded-lg bg-white shadow-xs group-hover:bg-blue-100 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            </div>
                                            <span class="font-bold text-sm">Admin Portal</span>
                                        </a>
                                    @endif
                                </div>

                                <div class="mt-2 pt-2 border-t border-slate-50">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex items-center space-x-3 w-full px-5 py-3 rounded-2xl text-red-500 hover:bg-red-50 transition-all group">
                                            <div class="p-2 rounded-lg bg-white shadow-xs group-hover:bg-red-100 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                            </div>
                                            <span class="font-bold text-sm">Sign Out</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold uppercase tracking-widest text-slate-900 hover:text-blue-600 transition-colors">Log In</a>
                        <a href="{{ route('register') }}"  class="min-w-[140px] px-8 py-3.5 text-center rounded-2xl bg-slate-900 text-white font-bold text-xs uppercase tracking-wide hover:bg-blue-600 hover:shadow-xl hover:shadow-blue-200 transition-all">Join Us</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Dynamic Content -->
    <main class="flex-1">
        @if(session('success'))
            <div id="flash-success" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 transition-all duration-500">
                <div class="bg-green-50 border border-green-100 text-green-700 px-6 py-4 rounded-2xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-bold text-sm">{{ session('success') }}</span>
                    </div>
                </div>
            </div>
            <script>
                setTimeout(function() {
                    var el = document.getElementById('flash-success');
                    if (el) {
                        el.style.opacity = '0';
                        el.style.transform = 'translateY(-8px)';
                        setTimeout(function() { el.style.display = 'none'; }, 500);
                    }
                }, 3000);
            </script>
        @endif

        @if(session('error'))
            <div id="flash-error" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 transition-all duration-500">
                <div class="bg-red-50 border border-red-100 text-red-700 px-6 py-4 rounded-2xl flex items-center justify-between shadow-sm">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-bold text-sm">{{ session('error') }}</span>
                    </div>
                </div>
            </div>
            <script>
                setTimeout(function() {
                    var el = document.getElementById('flash-error');
                    if (el) {
                        el.style.opacity = '0';
                        el.style.transform = 'translateY(-8px)';
                        setTimeout(function() { el.style.display = 'none'; }, 500);
                    }
                }, 3000);
            </script>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-24">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-start gap-16 mb-16">
                <div class="max-w-md">
                    <a href="{{ url('/') }}" class="text-3xl font-black text-white tracking-tighter mb-8 block">
                        Babi<span class="text-blue-500">Auto</span>
                    </a>
                    <p class="text-base leading-relaxed font-medium">
                        The gold standard of mobility in West Africa. Delivering elite experiences through premium service and a world-class fleet.
                    </p>
                </div>
                
                <div class="flex flex-wrap space-x-10 pt-4">
                    <a href="{{ route('home') }}" 
                    class="text-sm font-bold uppercase tracking-widest hover:text-white transition-colors">
                        Home
                    </a>

                    <a href="{{ route('vehicles.index') }}" 
                    class="text-sm font-bold uppercase tracking-widest hover:text-white transition-colors">
                        Fleet
                    </a>

                    <a href="{{ route('contact') }}" 
                    class="text-sm font-bold uppercase tracking-widest hover:text-white transition-colors">
                        Contact
                    </a>
                </div>

                <div class="pt-4 space-y-4">
                    <h5 class="text-white font-black text-xs uppercase tracking-widest mb-4">Contact Info</h5>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span class="text-sm">Abidjan, Cocody, Riviera 3</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span class="text-sm">+225 07 00 00 00 00</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 012-2V7a2 2 0 01-2-2H5a2 2 0 01-2 2v10a2 2 0 012 2z"></path></svg>
                            <span class="text-sm">contact@babiauto.com</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-8">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-600">&copy; {{ date('Y') }} BabiAuto Group</p>
                
            </div>
        </div>
    </footer>
</body>
</html>
