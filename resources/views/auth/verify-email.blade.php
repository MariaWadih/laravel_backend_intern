@extends('layouts.customer')

@section('content')
<section class="min-h-[70vh] flex items-center justify-center pt-32 pb-20 px-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-[40px] shadow-2xl shadow-slate-200 border border-slate-100 p-10">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-bold text-slate-900 mb-2">Verify Your Email</h1>
                <p class="text-slate-500 font-medium">Thanks for signing up! Please verify your email address by clicking the link we just sent you.</p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-6 p-4 bg-green-50 rounded-2xl border border-green-100 text-green-600 text-sm font-medium">
                    A new verification link has been sent to your email address.
                </div>
            @endif

            <div class="flex flex-col gap-4">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-3 rounded-2xl
                            bg-blue-600 text-white font-semibold text-base
                            hover:bg-blue-700
                            focus:outline-none focus:ring-4 focus:ring-blue-500/20
                            transition-all">
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-slate-500 font-bold hover:text-slate-700 transition-colors text-sm uppercase tracking-widest">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
