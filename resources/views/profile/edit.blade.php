@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 sm:py-6 space-y-6 sm:space-y-10">

    <!-- Page Header -->
    <div class="text-center mb-4 sm:mb-6">
        <img src="{{ asset('image/nnhslogo.png') }}" alt="Nabua National High School Logo"
             class="w-12 h-12 sm:w-16 sm:h-16 mx-auto mb-2 rounded-full border-2 border-[#2E6B3A] shadow">
        <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-[#2E6B3A]">My Profile</h1>
        <p class="text-[#2E6B3A]/70 text-xs sm:text-sm">Manage your account details, password, and preferences</p>
    </div>

    <!-- Profile Information -->
    <div class="p-4 sm:p-6 bg-white border-t-4 border-[#2E6B3A] shadow-lg rounded-xl">
        <div class="flex items-center mb-3 sm:mb-4 space-x-2">
            <div class="w-2 h-4 sm:h-6 bg-[#2E6B3A] rounded"></div>
            <h2 class="text-lg sm:text-xl font-bold text-[#2E6B3A]">Profile Information</h2>
        </div>
        <p class="text-xs sm:text-sm text-[#2E6B3A]/70 mb-3 sm:mb-4">
            Update your personal details and ensure your information is always accurate.
        </p>
        @include('profile.partials.update-profile-information-form')
    </div>

    <!-- Update Password -->
    <div class="p-4 sm:p-6 bg-white border-t-4 border-[#D2A940] shadow-lg rounded-xl">
        <div class="flex items-center mb-3 sm:mb-4 space-x-2">
            <div class="w-2 h-4 sm:h-6 bg-[#D2A940] rounded"></div>
            <h2 class="text-lg sm:text-xl font-bold text-[#2E6B3A]">Update Password</h2>
        </div>
        <p class="text-xs sm:text-sm text-[#2E6B3A]/70 mb-3 sm:mb-4">
            Keep your account secure by setting a strong and unique password.
        </p>
        @include('profile.partials.update-password-form')
    </div>

    <!-- Delete Account (Visible for non-admin users only) -->
    <!-- @if (Auth::user()->role->name !== 'admin')
        <div class="p-6 bg-white border-t-4 border-red-600 shadow-lg rounded-xl">
            <div class="flex items-center mb-4 space-x-2">
                <div class="w-2 h-6 bg-red-600 rounded"></div>
                <h2 class="text-xl font-bold text-red-700">Delete Account</h2>
            </div>
            <p class="text-sm text-red-600/80 mb-4">
                Permanently delete your account. This action cannot be undone — proceed with caution.
            </p>
            @include('profile.partials.delete-user-form')
        </div>
    @endif -->

    <!-- Footer -->
    <!-- <div class="text-center text-xs text-[#2E6B3A]/70 mt-8 border-t border-[#D2A940]/30 pt-4">
        <p>© {{ date('Y') }} SpenSys Enrollment System — Nabua National High School</p>
    </div> -->
</div>
@endsection
