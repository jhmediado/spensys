@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8"
     x-data="scheduleApp('{{ route('student.schedule.json') }}')"
     x-init="loadSchedule()">

  <!-- Header -->
  <div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">My Schedule</h1>
    <p class="text-gray-600">View your class schedule by semester.</p>
  </div>

  <!-- Semester Filter -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <div class="flex items-center gap-4">
      <span class="text-sm font-medium text-gray-700">Semester:</span>
      <button
        class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border transition-colors"
        :class="semester==='1' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
        @click="setSemester('1')"
      >1st Semester</button>

      <button
        class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border transition-colors"
        :class="semester==='2' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
        @click="setSemester('2')"
      >2nd Semester</button>

      <template x-if="loading">
        <span class="text-gray-500 text-sm ml-3">Loading...</span>
      </template>
    </div>
  </div>

  <template x-if="error">
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
      <p class="text-red-600 font-medium" x-text="error"></p>
    </div>
  </template>

  <template x-if="!error && data && data.semesters && data.semesters[semester]">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
      <div class="mb-4">
        <p class="text-sm text-gray-600">
          Academic Year: <span class="font-semibold" x-text="data.academic_year"></span> —
          Showing: <span class="font-semibold" x-text="semesterLabel"></span>
        </p>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Time</th>
              <template x-for="day in days" :key="day">
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" x-text="day"></th>
              </template>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <template x-for="slot in timeSlots" :key="slot">
              <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-600" x-text="slot"></td>

                <template x-for="day in days" :key="day + slot">
                  <td class="px-6 py-4 h-20 relative align-top">
                    <template x-for="event in filterEvents(day, slot)" :key="event.title + event.start_time + day">
                      <div class="absolute inset-1 bg-blue-500 text-white text-xs rounded-md p-2 shadow-sm overflow-hidden">
                        <div class="font-semibold" x-text="event.title"></div>
                        <div class="opacity-90" x-text="event.start_time + ' - ' + event.end_time"></div>
                        <div class="opacity-80 italic" x-text="event.teacher"></div>
                      </div>
                    </template>
                  </td>
                </template>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
    </div>
  </template>
</div>

<script>
function scheduleApp(url) {
  return {
    loading: true,
    error: '',
    data: null,
    semester: '1',
    get semesterLabel() {
      return this.semester === '1' ? '1st Semester' : '2nd Semester';
    },
    days: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
    timeSlots: [
      '7:00 am','8:00 am','9:00 am','10:00 am','11:00 am','12:00 pm',
      '1:00 pm','2:00 pm','3:00 pm','4:00 pm','5:00 pm'
    ],

    loadSchedule() {
      this.loading = true;
      fetch(url)
        .then(res => {
          if (!res.ok) throw new Error('Failed to load schedule');
          return res.json();
        })
        .then(json => {
          this.data = json;
          this.loading = false;
        })
        .catch(e => {
          this.error = e.message;
          this.loading = false;
        });
    },

    setSemester(sem) {
      if (this.semester !== sem) this.semester = sem;
    },

    filterEvents(day, slotLabel) {
      if (!this.data || !this.data.semesters || !this.data.semesters[this.semester]) return [];
      const semData = this.data.semesters[this.semester];
      const subjects = semData.subjects || [];
      const scheduleItems = semData.scheduleItems || [];

      const slotStartHour = this.parseHour(slotLabel);

      return scheduleItems
        .map(e => {
          const subj = subjects.find(s => s.id === e.section_subject_id);
          return {
            title: subj ? (subj.title || subj.name || 'Class') : 'Class',
            teacher: subj ? subj.teacher : '',
            day_of_week: e.day_of_week,
            start_time: e.start_time,
            end_time: e.end_time,
            startHour: this.parseHour(e.start_time),
            endHour: this.parseHour(e.end_time),
          };
        })
        .filter(ev => ev.day_of_week === day && slotStartHour >= ev.startHour && slotStartHour < ev.endHour)
        .map(ev => ({
          ...ev,
          start_time: this.formatTime(ev.start_time),
          end_time: this.formatTime(ev.end_time)
        }));
    },

    parseHour(t) {
      if (!t) return 0;
      if (t.includes('am') || t.includes('pm')) {
        let [h, m] = t.split(':');
        m = parseInt((m || '0').replace(/\D/g, '')) / 60;
        let hour = parseInt(h) + m;
        if (t.trim().toLowerCase().includes('pm') && h !== '12') hour += 12;
        if (t.trim().toLowerCase().includes('am') && h === '12') hour -= 12;
        return hour;
      }
      const [h, m] = t.split(':');
      return parseInt(h) + parseInt(m)/60;
    },

    formatTime(time) {
      if (!time) return '';
      let [h, m] = time.split(':');
      h = parseInt(h);
      const ampm = h >= 12 ? 'pm' : 'am';
      if (h > 12) h -= 12;
      if (h === 0) h = 12;
      return `${h}:${m} ${ampm}`;
    }
  };
}
</script>
@endsection