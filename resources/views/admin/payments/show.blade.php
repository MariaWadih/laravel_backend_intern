@extends('layouts.customer')

@section('title', 'Payment - BabiAuto Admin')

@section('content')
<section class="pt-32 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar -->
            <aside class="w-full lg:w-64 shrink-0">
                <div class="sticky top-32">
                    @include('admin.partials.sidebar')
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 space-y-8">
                <!-- Header -->
                <div class="flex items-center space-x-4 mb-2">
                    <a href="{{ route('admin.payments.index') }}" class="p-2.5 bg-white rounded-xl border border-slate-100 text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                    </a>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">Payment Detail</h1>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                    <!-- Essential Payment Info -->
                    <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-8 lg:p-10">
                        <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Transaction #{{ strtoupper($payment->transaction_ref) }}</span>
                        
                        <div class="mt-6 mb-10">
                            <h2 class="text-5xl font-black text-slate-900">${{ number_format($payment->amount, 0) }}</h2>
                            <div class="mt-4">
                                <span class="inline-flex px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm
                                    {{ $payment->status === 'completed' ? 'bg-green-600 text-white' : 
                                       ($payment->status === 'failed' ? 'bg-red-600 text-white' : 'bg-blue-600 text-white') }}">
                                    {{ $payment->status }}
                                </span>
                            </div>
                        </div>

                        <div class="pt-8 border-t border-slate-50">
                            <div class="grid grid-cols-2 gap-8">
                                <div>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-wider">Method</p>
                                    <p class="text-sm font-bold text-slate-900 mt-1 capitalize">{{ $payment->method }}</p>
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-wider">Date</p>
                                    <p class="text-sm font-bold text-slate-900 mt-1">{{ $payment->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions & Links -->
                    <div class="space-y-6">
                        <!-- Update Form -->
                        <div class="bg-white rounded-[32px] border border-slate-100 shadow-sm p-8">
                            <form action="{{ route('admin.payments.status', $payment->id) }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none font-bold text-slate-900 text-xs focus:ring-2 focus:ring-blue-600/10">
                                    <option value="pending" {{ $payment->status === 'pending' ? 'selected' : '' }}>Pending Verification</option>
                                    <option value="completed" {{ $payment->status === 'completed' ? 'selected' : '' }}>Mark as Completed</option>
                                    <option value="failed" {{ $payment->status === 'failed' ? 'selected' : '' }}>Mark as Failed</option>
                                </select>
                                <button type="submit" class="w-full py-4 rounded-2xl bg-slate-900 text-white font-black text-[10px] uppercase tracking-widest hover:bg-blue-600 shadow-lg shadow-slate-100 transition-all">
                                    Apply Status change
                                </button>
                            </form>
                        </div>

                        <!-- Quick Navigation -->
                        <div class="grid grid-cols-2 gap-4">
                            <a href="{{ route('admin.reservations.show', $payment->reservation_id) }}" class="p-6 bg-white rounded-[24px] border border-slate-100 hover:border-blue-200 transition-all flex flex-col items-center text-center group">
                                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 group-hover:text-blue-600 flex items-center justify-center mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" /></svg>
                                </div>
                                <span class="text-[9px] font-black text-slate-900 uppercase tracking-widest leading-none">View Reservation</span>
                            </a>
                            @if($payment->receipt)
                            <a href="{{ Storage::url($payment->receipt) }}" target="_blank" class="p-6 bg-white rounded-[24px] border border-slate-100 hover:border-blue-200 transition-all flex flex-col items-center text-center group">
                                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 group-hover:text-blue-600 flex items-center justify-center mb-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </div>
                                <span class="text-[9px] font-black text-slate-900 uppercase tracking-widest leading-none">View Receipt</span>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
