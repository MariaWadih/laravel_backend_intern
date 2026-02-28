@extends('layouts.customer')

@section('title', 'My Profile - BabiAuto')

@section('content')
<section class="py-20 px-4 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold text-slate-900 mb-2">My Profile</h1>
                <p class="text-slate-500 font-medium">Manage your account information and preferences</p>
            </div>
            <div class="h-16 w-16 bg-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-xl shadow-blue-200">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8">
            <!-- Profile Information -->
            <div class="bg-white rounded-[40px] shadow-2xl shadow-slate-200 border border-slate-100 p-8 md:p-12">
                <div class="flex items-center mb-8">
                    <div class="p-3 bg-blue-50 rounded-2xl mr-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Personal Information</h2>
                        <p class="text-sm text-slate-500">Update your account's profile information and email address.</p>
                    </div>
                </div>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('patch')

                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all" placeholder="John Doe">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all" placeholder="name@example.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all" placeholder="+225 01 02 03 04 05">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <button type="submit" class="px-8 py-4 rounded-2xl bg-blue-600 text-white font-bold hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-200 transition-all">
                            Save Changes
                        </button>

                        @if (session('status') === 'profile-updated')
                            <p class="text-sm text-green-600 font-bold animate-pulse">Saved successfully!</p>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Password Update -->
            <div class="bg-white rounded-[40px] shadow-2xl shadow-slate-200 border border-slate-100 p-8 md:p-12">
                <div class="flex items-center mb-8">
                    <div class="p-3 bg-blue-50 rounded-2xl mr-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Security</h2>
                        <p class="text-sm text-slate-500">Ensure your account is using a long, random password to stay secure.</p>
                    </div>
                </div>

                <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">Current Password</label>
                        <input type="password" name="current_password" required class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all">
                        @error('current_password')
                            <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">New Password</label>
                        <input type="password" name="password" required class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2 block ml-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" required class="w-full p-4 bg-slate-50 border-none rounded-2xl font-medium focus:ring-2 focus:ring-blue-500 transition-all">
                        @error('password_confirmation')
                            <p class="text-red-500 text-xs mt-1 ml-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <button type="submit" class="px-8 py-4 rounded-2xl bg-blue-600 text-white font-bold hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-200 transition-all">
                            Update Password
                        </button>

                        @if (session('status') === 'password-updated')
                            <p class="text-sm text-green-600 font-bold animate-pulse">Password updated!</p>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Danger Zone -->
            <div class="bg-red-50 rounded-[40px] border border-red-100 p-8 md:p-12">
                <div class="flex items-center mb-8">
                    <div class="p-3 bg-white rounded-2xl mr-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-red-900">Danger Zone</h2>
                        <p class="text-sm text-red-600">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
                    </div>
                </div>

                <div class="bg-white/50 p-6 rounded-3xl border border-red-200">
                    <form method="post" action="{{ route('profile.destroy') }}" class="flex items-center justify-between" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                        @csrf
                        @method('delete')
                        <div>
                            <h3 class="font-bold text-red-900">Delete Account</h3>
                            <p class="text-sm text-red-700/70">Permanently delete your account and all data.</p>
                            
                            <div class="mt-4 max-w-xs">
                                <label class="text-[10px] font-bold uppercase tracking-widest text-red-400 mb-1 block">Confirm Password</label>
                                <input type="password" name="password" required class="w-full p-3 bg-white border border-red-100 rounded-xl font-medium focus:ring-2 focus:ring-red-500 transition-all text-sm" placeholder="••••••••">
                                @error('password', 'userDeletion')
                                    <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <button type="submit" class="px-6 py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 transition-all hover:shadow-lg hover:shadow-red-200 self-end">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
