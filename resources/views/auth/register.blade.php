@extends('layouts.customer')

@section('content')
<section class="min-h-[70vh] flex items-center justify-center pt-20 pb-20 px-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-[40px] shadow-2xl shadow-slate-200 border border-slate-100 p-8">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-slate-900 mb-2">Join BabiAuto</h1>
                <p class="text-slate-500 font-medium">Create an account to start booking</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl text-red-600 text-sm font-medium">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Full Name -->
                <div>
                    <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">
                        Full Name
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="John Doe"
                        class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all @error('name') ring-2 ring-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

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
                        placeholder="name@example.com"
                        class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all @error('email') ring-2 ring-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password + Confirm -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">
                            Password
                        </label>
                        <input
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all @error('password') ring-2 ring-red-500 @enderror">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">
                            Confirm
                        </label>
                        <input
                            type="password"
                            name="password_confirmation"
                            required
                            placeholder="••••••••"
                            class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full py-4 rounded-2xl bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-200 transition-all mt-4">
                    Create Account
                </button>
            </form>

            <div class="mt-4 pt-4 border-t border-slate-100 text-center">
                <p class="text-slate-500 font-medium text-sm">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline ml-1">Log in here</a>
                </p>
            </div>

        </div>
    </div>
</section>
@endsection