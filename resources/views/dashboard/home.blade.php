@extends('layouts.app')

@section('content')
    <div class="card mb-2">
        <h1>Dashboard</h1>
        <p>Welcome back, {{ $user->name }}. School: <strong>{{ $school->name }}</strong></p>
    </div>

    <div class="stats-grid mb-2">
        <div class="stat-card">
            <h2>Students</h2>
            <p>{{ $counts['students'] }}</p>
        </div>
        <div class="stat-card">
            <h2>Teachers</h2>
            <p>{{ $counts['teachers'] }}</p>
        </div>
        <div class="stat-card">
            <h2>Staff & Admin</h2>
            <p>{{ $counts['staff'] }}</p>
        </div>
        <div class="stat-card">
            <h2>Timetable Entries</h2>
            <p>{{ $counts['timetables'] }}</p>
        </div>
        <div class="stat-card">
            <h2>Payments</h2>
            <p>{{ $counts['payments'] }}</p>
        </div>
        <div class="stat-card">
            <h2>Clubs & Teams</h2>
            <p>{{ $counts['teams'] }}</p>
        </div>
    </div>

    <div class="card mb-2">
        <div class="grid grid-2" style="align-items: center; gap: 1.5rem;">
            <div>
                <h2>Recent Activities</h2>
                <p class="small">Latest sensitive actions across the school dashboard.</p>
            </div>
            <div class="button secondary" style="justify-self: end;">View all activities</div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr><th>Time</th><th>Action</th><th>User</th><th>Details</th></tr>
                </thead>
                <tbody>
                    @foreach($activities as $activity)
                        <tr>
                            <td>{{ $activity->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $activity->action }}</td>
                            <td>{{ optional($activity->user)->name ?? 'System' }}</td>
                            <td>{{ json_encode($activity->details) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
