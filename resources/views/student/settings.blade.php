@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Account Settings</h1>
        <p class="text-gray-600">Manage your account information and preferences.</p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        
        {{-- Account Information --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Account Information</h3>
            
            <form action="/student/settings" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input type="text" name="name" value="{{ auth()->user()->name ?? (auth()->user()->student ? auth()->user()->student->first_name . ' ' . auth()->user()->student->last_name : 'No Name') }}" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-medium rounded-lg transition-colors">
                        <i class="bi bi-check-circle mr-2"></i>Update Information
                    </button>
                </div>
            </form>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="/student/profiling" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-person text-blue-600 text-sm"></i>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-800">Edit Profile</div>
                        <div class="text-xs text-gray-500">Update personal information</div>
                    </div>
                </a>
                <a href="/student/dashboard" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-speedometer2 text-green-600 text-sm"></i>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-800">Dashboard</div>
                        <div class="text-xs text-gray-500">View overview</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    {{-- Password Change --}}
    <div class="mt-4 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Change Password</h3>
        
        <form action="/student/settings/password" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                    <input type="password" name="current_password" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                    <input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                    <i class="bi bi-shield-lock mr-2"></i>Change Password
                </button>
            </div>
        </form>
    </div>

    {{-- Preferences --}}
    <div class="mt-6 bg-white rounded-2xl shadow-md border border-gray-200 p-8">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Preferences</h3>
        
        <form action="/student/settings/preferences" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Notifications</label>
                    <select name="email_notifications" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="all" selected>All notifications</option>
                        <option value="important">Important only</option>
                        <option value="none">None</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                    <select name="language" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="en" selected>English</option>
                        <option value="fil">Filipino</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                    <i class="bi bi-gear mr-2"></i>Save Preferences
                </button>
            </div>
        </form>
    </div>

    {{-- Account Actions --}}
    <div class="mt-6 bg-white rounded-2xl shadow-md border border-red-200 p-8">
        <h3 class="text-xl font-bold text-red-800 mb-6">Account Actions</h3>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg">
                <div>
                    <h4 class="font-semibold text-red-800">Delete Account</h4>
                    <p class="text-sm text-red-600">Permanently delete your account and all data</p>
                </div>
                <button type="button" onclick="alert('Contact administrator to delete account')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="bi bi-trash mr-2"></i>Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection