@extends('layouts.customer')

@section('title', 'Insurance Protection - BabiAuto Admin')

@section('content')
<section class="pt-32 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar Navigation (Same as Dashboard) -->
            <aside class="w-full lg:w-64 shrink-0">
                <div class="sticky top-32 space-y-6">
                    @include('admin.partials.sidebar')
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 space-y-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Risk <span class="text-blue-600">Profiles.</span></h1>
                        <p class="text-slate-400 font-bold text-xs uppercase tracking-widest mt-2">Manage insurance and protection plans</p>
                    </div>
                    <a href="{{ route('admin.insurance-plans.create') }}" class="px-8 py-4 rounded-2xl bg-blue-600 text-white font-bold text-xs uppercase tracking-widest hover:bg-blue-700 shadow-xl shadow-blue-100 transition-all flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
                        <span>Add Plan</span>
                    </a>
                </div>

                <div class="bg-white rounded-[40px] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50/50">
                                <tr>
                                    <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Plan Name</th>
                                    <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Coverage Details</th>
                                    <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Daily Investment</th>
                                    <th class="px-10 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($plans as $plan)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-10 py-6">
                                            <span class="text-sm font-bold text-slate-900">{{ $plan->name }}</span>
                                        </td>
                                        <td class="px-10 py-6 max-w-xs">
                                            <p class="text-sm font-medium text-slate-500 truncate">{{ $plan->coverage_details }}</p>
                                        </td>
                                        <td class="px-10 py-6">
                                            <span class="text-sm font-black text-blue-600">+${{ number_format($plan->price_per_day, 2) }}</span>
                                        </td>
                                        <td class="px-10 py-6 text-right space-x-2">
                                            <div class="flex items-center justify-end space-x-2">
                                                <a href="{{ route('admin.insurance-plans.edit', $plan->id) }}" class="p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-blue-600 transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                                </a>
                                                <form action="{{ route('admin.insurance-plans.destroy', $plan->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this protection plan?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-red-500 transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
