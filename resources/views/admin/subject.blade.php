@extends('layouts.app')

@section('content')
    <div class="container mx-auto mt-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Subjects</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.subjects.download') }}"
                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition flex items-center gap-1">
                    <i class="bi bi-download"></i> Download PDF
                </a>
                <a href="{{ route('admin.subjects.create') }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Add Subject</a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 text-green-700 bg-green-100 border border-green-300 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 rounded shadow-sm divide-y divide-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-2 px-3 border border-gray-300">ID</th>
                        <th class="py-2 px-3 border border-gray-300">Name</th>
                        <th class="py-2 px-3 border border-gray-300">Code</th>
                        <th class="py-2 px-3 border border-gray-300">Description</th>
                        <th class="py-2 px-3 border border-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($subjects as $subject)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-3 border border-gray-300">{{ $subject->id }}</td>
                            <td class="py-2 px-3 border border-gray-300">{{ $subject->name }}</td>
                            <td class="py-2 px-3 border border-gray-300">{{ $subject->code }}</td>
                            <td class="py-2 px-3 border border-gray-300">{{ $subject->description }}</td>
                            <td class="py-2 px-3 border border-gray-300 flex space-x-2">
                                <a href="{{ route('admin.subjects.edit', $subject) }}"
                                    class="inline-block px-3 py-1 text-sm text-white bg-yellow-500 rounded hover:bg-yellow-600">Edit</a>
                                <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this subject?');"
                                    class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 text-sm text-white bg-red-500 rounded hover:bg-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 px-3 text-center text-gray-500 border border-gray-300">No
                                subjects found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
