@extends('layouts.app')

@section('content')
    <div class="container mx-auto mt-8 max-w-lg">
        <h1 class="text-xl font-bold mb-4">Edit Subject</h1>

        {{-- Flash success message --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form-wide errors --}}
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-400 text-red-700 px-4 py-3 mb-4">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.subjects.update', $subject) }}" method="POST"
            class="space-y-4 bg-white p-6 rounded shadow">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium mb-1">
                    Subject Name
                    <span class="text-xs text-gray-500 block">
                        Required, unique, 2–100 characters.
                    </span>
                </label>
                <input type="text" name="name" value="{{ old('name', $subject->name) }}" required minlength="2"
                    maxlength="100"
                    class="w-full rounded px-3 py-2 @error('name') @else border-gray-300 @enderror"
                    title="Unique subject name, 2 to 100 characters">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-1">
                    Subject Code
                    <span class="text-xs text-gray-500 block">
                        Required, unique, up to 20 characters. Letters/numbers/dash/underscore only.
                    </span>
                </label>
                <input type="text" name="code" value="{{ old('code', $subject->code) }}" required maxlength="20"
                    pattern="^[A-Za-z0-9_-]+$"
                    class="w-full border @error('code') @else border-gray-300 @enderror rounded px-3 py-2"
                    title="Letters, numbers, dashes, and underscores only">
                @error('code')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-1">
                    Description
                    <span class="text-xs text-gray-500 block">
                        Optional. You may enter further details about this subject (max 500 chars).
                    </span>
                </label>
                <textarea name="description" rows="3" maxlength="500"
                    class="w-full border @error('description') @else border-gray-300 @enderror rounded px-3 py-2">{{ old('description', $subject->description) }}</textarea>
                @error('description')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('admin.subjects.index') }}"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-gray-800">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white hover:bg-blue-700">
                    Update Subject
                </button>
            </div>
        </form>
    </div>
@endsection
