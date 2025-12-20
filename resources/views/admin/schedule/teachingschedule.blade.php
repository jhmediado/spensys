@extends('layouts.app')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet" />
@endsection

@section('content')
    <div class="max-w-5xl mx-auto mt-8">
        <h2 class="text-2xl font-bold mb-6 text-center">Teaching Schedule</h2>
        <div id="calendar" class="bg-white shadow rounded-lg border border-gray-200 p-4"
            style="min-height: 700px; max-width: 100%;"></div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: ''
                },
                events: [{
                        title: 'Algebra 101',
                        start: '2024-06-14'
                    },
                    {
                        title: 'Science Club',
                        start: '2024-06-15'
                    }
                ],
                dateClick: function(info) {
                    var title = prompt('What is the class/schedule?');
                    if (title) {
                        calendar.addEvent({
                            title: title,
                            start: info.dateStr,
                            allDay: true
                        });
                    }
                },
                aspectRatio: 1.55,
                height: 650 // Ensures fixed height for calendar
            });
            calendar.render();
        });
    </script>
@endsection
