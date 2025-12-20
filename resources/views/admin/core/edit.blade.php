@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50 py-10 px-2">
        <div class="max-w-xl mx-auto">
            <h1 class="text-3xl font-extrabold text-gray-800 mb-8 text-center tracking-tight">Edit Core Subject</h1>

            @if (session('success'))
                <div class="mb-8 animate-fade-in-down">
                    <div class="rounded bg-green-100 border border-green-300 text-green-800 px-4 py-3 text-center shadow">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded bg-red-50 border border-red-200 text-red-700 px-4 py-3 shadow">
                    <ul class="list-disc list-inside space-y-1 text-left">
                        @foreach ($errors->all() as $error)
                            <li class="pl-2">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('core-subjects.update', $coreSubject) }}" method="POST"
                class="space-y-6 bg-white shadow-xl transition transform hover:scale-[1.01] rounded-xl px-8 py-10 ring-1 ring-slate-100">
                @csrf
                @method('PUT')

                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                        Code <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="code" name="code"
                        class="block w-full rounded border @error('code') border-red-400 @enderror shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2 text-gray-800"
                        value="{{ old('code', $coreSubject->code) }}" required>
                    <small class="text-slate-400 text-xs mt-1">e.g. ENG101</small>
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Title (English) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title"
                        class="block w-full rounded border @error('title') border-red-400 @enderror shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2 text-gray-800"
                        value="{{ old('title', $coreSubject->title) }}" required>
                    <small class="text-slate-400 text-xs mt-1">The official subject name in English</small>
                </div>


                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 sm:gap-6 pt-4">
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-2 bg-blue-600 hover:bg-blue-700 text-white text-base font-semibold rounded shadow transition focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
                        <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update
                    </button>
                    <a href="{{ route('core-subjects.index') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded text-base font-semibold shadow transition focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        @keyframes fade-in-down {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-down {
            animation: fade-in-down 0.4s;
            ">
    </style>
@endpush
