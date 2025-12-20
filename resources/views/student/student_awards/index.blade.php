@extends('layouts.app')

@section('content')
<div class="max-w-auto mx-auto py-10 px-6">
    {{-- Page header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">🎓 My Awards</h1>
            <p class="text-gray-500 mt-1 text-sm">Review your academic and extra-curricular achievements.</p>
        </div>
        {{-- Optional student badge or profile --}}
        <div class="bg-indigo-50 px-4 py-2 rounded-lg text-indigo-700 font-medium border border-indigo-100 mt-4 sm:mt-0 shadow-sm">
            {{ trim(collect([
                $student->first_name,
                $student->middle_name,
                $student->last_name,
                $student->suffix
            ])->filter()->join(' ')) }}
        </div>
    </div>

    {{-- Flash success message --}}
    @if (session('success'))
        <div 
            class="mb-6 bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded-md shadow transition"
        >
            <div class="flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.122a1 1 0 011.415-1.415L8.414 12.586l7.879-7.879a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Awards card --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <div class="flex justify-between items-center px-6 py-4 bg-gray-50 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-700">Awards Summary</h2>
            @if($studentAwards->count())
                <span class="text-sm text-gray-500">Total: {{ $studentAwards->count() }}</span>
            @endif
        </div>

        <div class="overflow-x-auto">
            @if($studentAwards->count())
                <table class="min-w-full border-collapse text-sm text-gray-700">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                            <th class="py-3 px-6 text-left font-semibold">#</th>
                            <th class="py-3 px-6 text-left font-semibold">Academic Year</th>
                            <th class="py-3 px-6 text-left font-semibold">Title</th>
                            <th class="py-3 px-6 text-left font-semibold">Description</th>
                            <th class="py-3 px-6 text-left font-semibold">Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentAwards as $award)
                            <tr class="border-t border-gray-100 hover:bg-indigo-50 transition-colors duration-150">
                                <td class="py-3 px-6">{{ $award->id }}</td>
                                <td class="py-3 px-6 text-gray-800 font-medium">{{ $award->academicYear->year_label }}</td>
                                <td class="py-3 px-6">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-2 h-2 rounded-full {{ $award->type === 'Academic' ? 'bg-green-500' : 'bg-blue-500' }}"></div>
                                        <span class="font-semibold text-gray-800">{{ $award->title }}</span>
                                    </div>
                                </td>
                                <td class="py-3 px-6 text-gray-600">
                                    {{ $award->description ?? '—' }}
                                </td>
                                <td class="py-3 px-6">
                                    @if($award->type === 'Academic')
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                            📘 Academic
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                            🏆 Extra Curricular
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-12 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-3 h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-gray-500 text-base font-medium">You don’t have any awards yet.</p>
                    <p class="text-sm text-gray-400">Achievements will appear here once recorded.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection