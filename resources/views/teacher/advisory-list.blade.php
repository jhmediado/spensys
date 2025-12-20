@extends('layouts.app')

@section('title', 'Advisory Student List')

@section('content')
<div class="w-full space-y-2">

<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3 sm:p-4">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0">
    <div class="flex items-center gap-2 sm:gap-3">
      <div class="bg-white/20 p-1.5 sm:p-2 rounded-lg">
        <i class="bi bi-people text-white text-sm sm:text-base"></i>
      </div>
      <div>
        <h1 class="text-base sm:text-lg font-bold text-white">Advisory Student List – {{ $section->name ?? 'N/A' }}</h1>
        <p class="text-blue-100 text-xs">Manage your advisory class students</p>
      </div>
    </div>
  </div>
</div>

<!-- Section Information -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <h2 class="font-semibold text-gray-900 mb-2 text-sm sm:text-base flex items-center gap-2">
    <i class="bi bi-info-circle text-blue-600"></i>
    Section Information
  </h2>
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-3 border border-blue-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-blue-600">Section</p>
          <p class="text-lg font-bold text-blue-900">{{ $section->name ?? 'N/A' }}</p>
        </div>
        <div class="bg-blue-500 p-1.5 rounded">
          <i class="bi bi-building text-white text-sm"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-3 border border-green-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-green-600">Grade Level</p>
          <p class="text-lg font-bold text-green-900">{{ $section->grade_level ?? 'N/A' }}</p>
        </div>
        <div class="bg-green-500 p-1.5 rounded">
          <i class="bi bi-mortarboard text-white text-sm"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-3 border border-purple-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-purple-600">Adviser</p>
          <p class="text-sm font-bold text-purple-900">
            @if($section && $section->adviser)
              {{ $section->adviser->first_name }} {{ $section->adviser->last_name }}
            @else
              N/A
            @endif
          </p>
        </div>
        <div class="bg-purple-500 p-1.5 rounded">
          <i class="bi bi-person-workspace text-white text-sm"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Student List -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200">
  <div class="bg-gray-50 p-3 border-b border-gray-200">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-2">
        <div class="bg-gray-600 p-1 rounded">
          <i class="bi bi-list-ul text-white text-xs"></i>
        </div>
        <h3 class="text-sm font-semibold text-gray-900">Official Student List</h3>
      </div>
    </div>
  </div>
  <div class="p-3">

    @foreach (['Male', 'Female'] as $sex)
      @php
        $filteredStudents = $students
          ->where('sex', $sex)
          ->sortBy(fn($s) => $s->last_name . ' ' . $s->first_name);
      @endphp

      @if($filteredStudents->count())
        <div class="mb-4">
          <h4 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
            <i class="bi bi-{{ $sex === 'Male' ? 'person' : 'person-dress' }} text-{{ $sex === 'Male' ? 'blue' : 'pink' }}-600"></i>
            {{ $sex === 'Male' ? 'Male Students' : 'Female Students' }}
            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">{{ $filteredStudents->count() }} total</span>
          </h4>

          <div class="overflow-x-auto">
            <table class="data-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Student Name</th>
                  <th>LRN</th>
                  <th>Grade Level</th>
                  <th>Section</th>
                  <th>Status</th>
                  <th>Awards</th>
                </tr>
              </thead>
              <tbody>
                @foreach($filteredStudents as $student)
                  <tr class="hover:bg-gray-50">
                    <td>{{ $loop->iteration }}</td>
                    <td class="font-medium">
                      {{ $student->last_name }}, {{ $student->first_name }}
                      {{ $student->middle_name ? $student->middle_name[0] . '.' : '' }}
                    </td>
                    <td class="text-center">{{ $student->LRN ?? '—' }}</td>
                    <td class="text-center">{{ $student->current_grade_level ?? '-' }}</td>
                    <td class="text-center">{{ $section->name ?? '-' }}</td>
                    <td class="text-center">
                      <span class="px-2 py-1 rounded text-xs font-medium
                        {{ $student->is_passed == 1 ? 'bg-green-100 text-green-700' :
                           ($student->is_passed == '0' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500') }}">
                        {{ $student->is_passed == 1 ? 'Enrolled' :
                           ($student->is_passed == '0' ? 'Failed' : 'N/A') }}
                      </span>
                    </td>
                    <td class="text-center">
                      <button class="bg-blue-600 hover:bg-blue-700 text-white px-2 py-1 rounded text-xs transition-colors"
                        onclick="openAwardModal({{ $student->id }})">
                        <i class="bi bi-award"></i> Awards
                      </button>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        @foreach($filteredStudents as $student)
          <div id="awards-modal-{{ $student->id }}"
              class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
              <div class="bg-white rounded-lg shadow-xl w-full max-w-lg mx-4 relative">
                  <!-- Modal Header -->
                  <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-3 rounded-t-lg">
                    <div class="flex items-center justify-between">
                      <div class="flex items-center gap-2">
                        <div class="bg-white/20 p-1 rounded">
                          <i class="bi bi-award text-white text-sm"></i>
                        </div>
                        <h3 class="font-semibold text-sm">
                          Awards – {{ $student->last_name }}, {{ $student->first_name }}
                        </h3>
                      </div>
                      <button class="text-white hover:text-blue-200 transition-colors"
                          onclick="closeAwardModal({{ $student->id }})">
                        <i class="bi bi-x text-lg"></i>
                      </button>
                    </div>
                  </div>
                  
                  <div class="p-4">
                    <!-- Awards List -->
                    <div class="bg-gray-50 rounded-lg p-3 mb-4">
                      <h4 class="text-sm font-medium text-gray-900 mb-2">Current Awards</h4>
                      <div class="max-h-32 overflow-y-auto space-y-2">
                        @forelse($student->awards as $award)
                          <div class="bg-white rounded p-2 border border-gray-200">
                            <div class="flex items-center justify-between">
                              <div>
                                <p class="text-sm font-medium text-gray-900">{{ $award->title }}</p>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $award->type }}</span>
                              </div>
                            </div>
                            @if($award->description)
                              <p class="text-xs text-gray-600 mt-1">{{ $award->description }}</p>
                            @endif
                          </div>
                        @empty
                          <p class="text-gray-500 italic text-sm">No awards or extra curriculars yet.</p>
                        @endforelse
                      </div>
                    </div>

                    <!-- Add Award Form -->
                    <form action="{{ route('teacher.awards.store', $student->id) }}" method="POST" class="space-y-3">
                      @csrf
                      <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Award Title</label>
                        <input type="text" name="title" required
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                      </div>

                      <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                          <option value="Academic">Academic</option>
                          <option value="Extra Curricular">Extra Curricular</option>
                        </select>
                      </div>

                      <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="2" placeholder="Optional notes..."
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                      </div>

                      <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeAwardModal({{ $student->id }})"
                          class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1.5 rounded text-sm transition-colors">
                          Cancel
                        </button>
                        <button type="submit"
                          class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-sm transition-colors">
                          <i class="bi bi-plus"></i> Add Award
                        </button>
                      </div>
                    </form>
                  </div>
              </div>
          </div>
        @endforeach
      @endif
    @endforeach

  </div>
</div>

<!-- Summary Statistics -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <h3 class="font-semibold text-gray-900 mb-2 text-sm flex items-center gap-2">
    <i class="bi bi-bar-chart text-blue-600"></i>
    Summary Statistics
  </h3>
  <div class="grid grid-cols-3 gap-3">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-3 border border-blue-200 text-center">
      <p class="text-xs font-medium text-blue-600">Total Male</p>
      <p class="text-xl font-bold text-blue-900">{{ $students->where('sex', 'Male')->count() }}</p>
    </div>
    <div class="bg-gradient-to-br from-pink-50 to-pink-100 rounded-lg p-3 border border-pink-200 text-center">
      <p class="text-xs font-medium text-pink-600">Total Female</p>
      <p class="text-xl font-bold text-pink-900">{{ $students->where('sex', 'Female')->count() }}</p>
    </div>
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-3 border border-green-200 text-center">
      <p class="text-xs font-medium text-green-600">Grand Total</p>
      <p class="text-xl font-bold text-green-900">{{ $students->count() }}</p>
    </div>
  </div>
</div>

</div>

<!-- Modal JavaScript -->
<script>
  function openAwardModal(id) {
    document.getElementById(`awards-modal-${id}`).classList.remove('hidden');
  }

  function closeAwardModal(id) {
    document.getElementById(`awards-modal-${id}`).classList.add('hidden');
  }
</script>

@endsection