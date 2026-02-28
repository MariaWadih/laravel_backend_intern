@extends('layouts.customer')

@section('content')
<section class="min-h-[70vh] flex items-center justify-center pt-32 pb-20 px-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-[40px] shadow-2xl shadow-slate-200 border border-slate-100 p-10">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-bold text-slate-900 mb-2">Create New Password</h1>
                <p class="text-slate-500 font-medium">Please enter your new password below</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 rounded-2xl border border-red-100 text-red-600 text-sm font-medium">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
                @csrf
                
                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div>
                    <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus readonly class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all opacity-70 cursor-not-allowed">
                </div>

                <!-- Password -->
                <div>
                    <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">New Password</label>
                    <input type="password" name="password" required class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all" placeholder="••••••••">
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all" placeholder="••••••••">
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-2xl
                        bg-blue-600 text-white font-semibold text-base
                        hover:bg-blue-700
                        focus:outline-none focus:ring-4 focus:ring-blue-500/20
                        transition-all">
                    Reset Password
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
