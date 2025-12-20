@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Add Subject</h1>

        {{-- Error messages --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-5">
                <strong class="font-bold">Whoops!</strong>
                <ul class="mt-2 list-disc px-6">
                    @foreach ($errors->all() as $error)
                        <li class="text-red-700">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.subjects.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Subject Name:
                    <span class="text-xs text-gray-500 block">
                        Required, unique, 2–100 characters.
                    </span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Unique subject name, 2 to 100 characters">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Subject Code:
                    <span class="text-xs text-gray-500 block">
                        Required, unique, up to 20 chars. Letters/numbers/dash/underscore only.
                    </span>
                </label>
                <input type="text" name="code" value="{{ old('code') }}" required maxlength="20"
                    pattern="^[A-Za-z0-9_-]+$"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Letters, numbers, dashes and underscores only">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Description:
                    <span class="text-xs text-gray-500 block">
                        Optional, describe the subject (max 500 characters).
                    </span>
                </label>
                <textarea name="description" rows="3" maxlength="500"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >{{ old('description') }}</textarea>
            </div>

            <div class="text-center">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded shadow">
                    Save Subject
                </button>
            </div>
        </form>
    </div>
@endsection