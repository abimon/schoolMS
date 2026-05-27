@extends('layouts.app')

@section('content')
<div class="card mb-5">
    <h1>Super Admin Portal</h1>
    <p>Manage all schools, create school administrators, and operate a school as an admin.</p>
</div>

<div class="card mb-5">
    <div class="grid stats-grid">
        <div class="stat-card">
            <h2>Schools</h2>
            <p>{{ $schools->count() }}</p>
        </div>
        <div class="stat-card">
            <h2>Active School Context</h2>
            <p>{{ isset($currentSchool) ? $currentSchool->name :'None selected' }}</p>
        </div>
    </div>
</div>

<div class="card mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Schools</h2>
        <a href="{{ route('schools.create') }}" class="btn btn-primary">Add School</a></div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Admins</th>
                    <th>Users</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($schools as $school)
                <tr>
                    <td>{{ $school->name }}</td>
                    <td>{{ $school->users()->where('role', 'administrator')->count() }}</td>
                    <td>{{ $school->users()->count() }}</td>
                    <td>
                        <form method="POST" action="{{ route('superadmin.operateSchool', $school) }}">
                            @csrf
                            <button class="btn btn-sm btn-primary" type="submit">Operate as Admin</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card mb-5">
    <h2>Create School Administrator</h2>
    <form method="POST" action="{{ route('superadmin.storeSchoolAdmin') }}">
        @csrf
        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem;">
            <div class="form-group">
                <label>School</label>
                <select class="form-select" name="school_id" required>
                    <option value="">Select a school</option>
                    @foreach($schools as $school)
                    <option value="{{ $school->id }}">{{ $school->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Name</label>
                <input class="form-control" type="text" name="name" required />
            </div>
            <div class="form-group">
                <label>Email</label>
                <input class="form-control" type="email" name="email" required />
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input class="form-control" type="text" name="phone" required />
            </div>
            <div class="form-group">
                <label>Password</label>
                <input class="form-control" type="password" name="password" required />
            </div>
        </div>
        <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
            <button class="button" type="submit">Create School Admin</button>
        </div>
    </form>
</div>
@endsection