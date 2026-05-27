@extends('layouts.app')

@section('content')
    <div class="card mb-2">
        <h1>Co‑curricular Activities</h1>
        <p>Track school teams and clubs.</p>
    </div>

    <div class="card mb-2">
        <h2>Create Team or Club</h2>
        <form method="POST" action="{{ route('cocurricular.storeTeam') }}">
            @csrf
            <label>Name</label>
            <input class="form-control" type="text" name="name" required />
            <label>Category</label>
            <input class="form-control" type="text" name="category" />
            <label>Coach</label>
            <select class="form-select" name="coach_id">
                <option value="">-- Optional --</option>
                @foreach($school->users()->whereIn('role', ['teacher', 'administrator'])->get() as $coach)
                    <option value="{{ $coach->id }}">{{ $coach->name }}</option>
                @endforeach
            </select>
            <label>Description</label>
            <textarea class="textarea" name="description"></textarea>
            <button class="button" type="submit">Create Team / Club</button>
        </form>
    </div>

    <div class="card mb-2">
        <h2>School Teams and Clubs</h2>
        <table class="table">
            <thead><tr><th>Name</th><th>Category</th><th>Coach</th><th>Members</th></tr></thead>
            <tbody>
                @foreach($teams as $team)
                    <tr>
                        <td>{{ $team->name }}</td>
                        <td>{{ $team->category ?? 'General' }}</td>
                        <td>{{ optional($team->coach)->name ?? 'Unassigned' }}</td>
                        <td>{{ $team->members->count() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
