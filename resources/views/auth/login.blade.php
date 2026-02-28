@extends('layouts.customer')

@section('title', 'Log In - BabiAuto')

@section('content')
<section class="min-h-[70vh] flex justify-center pt-32 pb-20 px-4">
    <div class="max-w-md md:max-w-lg w-full">
        <div class="bg-white rounded-[40px] shadow-2xl shadow-slate-200 border border-slate-100 p-10 min-h-[600px]">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-slate-900 mb-2">Welcome Back</h1>
                <p class="text-slate-500 font-medium">Sign in to your BabiAuto account</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-6 p-4 bg-green-50 rounded-2xl border border-green-100 text-green-600 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Errors -->
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl text-red-600 text-sm font-medium">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">
                        Email Address
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="name@example.com"
                        class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all @error('email') ring-2 ring-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <div class="flex justify-between items-center mb-2 ml-1">
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-400">
                            Password
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-[10px] font-black uppercase tracking-widest text-blue-500 hover:text-blue-600 transition-colors">
                                Forgot password?
                            </a>
                        @endif
                    </div>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all">
                </div>

                <!-- Remember Me -->
                <div class="flex items-center gap-3 ml-1">
                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                        class="w-4 h-4 rounded text-blue-600 border-slate-200 focus:ring-blue-500 cursor-pointer">
                    <label for="remember" class="ml-2 text-xs font-bold text-slate-500 cursor-pointer">
                        Keep me signed in
                    </label>
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full py-4 rounded-2xl bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-200 transition-all">
                    Sign In
                </button>
            </form>

            <div class="mt-4 pt-4 border-t border-slate-100 text-center">
                <p class="text-slate-500 font-medium text-sm">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline ml-1">Join BabiAuto</a>
                </p>
            </div>

        </div>
    </div>
</section>
@endsection
