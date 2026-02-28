@extends('layouts.customer')

@section('title', 'Financial Overview - BabiAuto Admin')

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
                        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Financial <span class="text-blue-600">Assets.</span></h1>
                        <p class="text-slate-400 font-bold text-xs uppercase tracking-widest mt-2">Monitor rental revenue and transactions</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-50 border border-green-100 text-green-600 px-6 py-4 rounded-2xl font-bold text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-[40px] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50/50">
                                <tr>
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Transaction</th>
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Customer</th>
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Amount</th>
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Method</th>
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Date</th>
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($payments as $payment)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-8 py-6">
                                            <div class="flex flex-col">
                                                <span class="text-xs font-black text-slate-900">#{{ strtoupper($payment->transaction_ref) }}</span>
                                                <span class="text-[10px] font-bold text-slate-400 mt-1 uppercase">RES #{{ $payment->reservation_id }}</span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold text-slate-900">{{ $payment->reservation->user->name }}</span>
                                                <span class="text-[10px] font-bold text-blue-500 mt-1 uppercase tracking-tighter">{{ $payment->reservation->user->email }}</span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="text-sm font-black text-slate-900">${{ number_format($payment->amount, 2) }}</span>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="px-3 py-1 bg-slate-100 rounded-lg text-[10px] font-bold text-slate-600 uppercase">{{ $payment->method }}</span>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="inline-flex px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest 
                                                {{ $payment->status === 'completed' ? 'bg-green-50 text-green-600' : 
                                                   ($payment->status === 'failed' ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600') }}">
                                                {{ $payment->status }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tight">{{ $payment->created_at->format('M d, Y') }}</span>
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <a href="{{ route('admin.payments.show', $payment->id) }}" class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-slate-900 text-white font-bold text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-all shadow-lg shadow-slate-200">
                                                <span>Review</span>
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-8">
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
