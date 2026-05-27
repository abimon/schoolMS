@extends('layouts.app')

@section('content')
    <div class="card mb-2">
        <h1>Academics</h1>
        <p>Manage timetables, exams and teacher evaluations.</p>
    </div>

    <div class="card mb-2">
        <form method="POST" action="{{ route('academics.generateTimetable') }}">
            @csrf
            <button class="button" type="submit">Generate Timetable Automatically</button>
        </form>
    </div>

    <div class="grid grid-3 mb-2">
        <div class="card">
            <h2>Timetable Records</h2>
            <p>{{ $school->timetables()->count() }}</p>
        </div>
        <div class="card">
            <h2>Exam Plans</h2>
            <p>{{ $exams->count() }}</p>
        </div>
        <div class="card">
            <h2>Teacher Evaluations</h2>
            <p>{{ $evaluations->count() }}</p>
        </div>
    </div>

    <div class="card mb-2">
        <h2>Recent Timetable Items</h2>
        <table class="table">
            <thead><tr><th>Class</th><th>Subject</th><th>Teacher</th><th>Day</th><th>Time</th></tr></thead>
            <tbody>
                @foreach($timetables as $item)
                    <tr>
                        <td>{{ $item->classLevel->name }}</td>
                        <td>{{ $item->subject->name }}</td>
                        <td>{{ $item->teacher->name }}</td>
                        <td>{{ $item->day }}</td>
                        <td>{{ $item->starts_at }} - {{ $item->ends_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
