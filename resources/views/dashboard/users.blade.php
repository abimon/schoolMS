@extends('layouts.app')

@section('content')
<div class="card mb-2">
    <h1>User Management</h1>
    <p>Register students, parents, teachers, administrators and non-teaching staff.</p>
</div>
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Create User</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card mb-2">
                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf
                        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                            <div class="form-group">
                                <label>Name</label>
                                <input class="form-control" type="text" name="name" required />
                            </div>
                            <div class="form-group">
                                <label>Role</label>
                                <select class="form-select" name="role" required>
                                    @foreach($roles as $role)
                                    <option value="{{ $role }}">{{ ucfirst(str_replace('_', ' ', $role)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input class="form-control" type="email" name="email" />
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input class="form-control" type="text" name="phone" />
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input class="form-control" type="password" name="password" />
                            </div>
                            <div class="form-group student-only" style="display:none;">
                                <label>Admission Number</label>
                                <input class="form-control" type="text" name="admission_number" />
                            </div>
                            <div class="form-group student-only" style="display:none;">
                                <label>Enrollment Date</label>
                                <input class="form-control" type="date" name="enrollment_date" />
                            </div>
                            <div class="form-group student-only" style="display:none;">
                                <label>Guardian Name</label>
                                <input class="form-control" type="text" name="guardian_name" />
                            </div>
                            <div class="form-group student-only" style="display:none;">
                                <label>Guardian Email</label>
                                <input class="form-control" type="email" name="guardian_email" />
                            </div>
                            <div class="form-group student-only" style="display:none;">
                                <label>Relationship</label>
                                <input class="form-control" type="text" name="relationship" />
                            </div>
                            <div class="form-group">
                                <label>Class</label>
                                <select class="form-select" name="class_level_id">
                                    <option value="">-- Optional class --</option>
                                    @foreach($classLevels as $classLevel)
                                    <option value="{{ $classLevel->id }}">{{ $classLevel->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
                            <button class="button" type="submit">Create User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="assignTeacherModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Assign Teacher</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card mb-2">
                    <h2>Teacher Assignments</h2>
                    <form method="POST" action="{{ route('users.assignTeacher') }}">
                        @csrf
                        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem;">
                            <div class="form-group">
                                <label>Teacher</label>
                                <select class="form-select" name="teacher_id" required>
                                    @foreach($school->users()->where('role', 'teacher')->get() as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Subject</label>
                                <select class="form-select" name="subject_id" required>
                                    @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Class</label>
                                <select class="form-select" name="class_level_id" required>
                                    @foreach($classLevels as $classLevel)
                                    <option value="{{ $classLevel->id }}">{{ $classLevel->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div style="margin-top: 1.25rem; display: flex; justify-content: flex-end;">
                            <button class="button" type="submit">Assign Teacher</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-2">
    <div class="d-flex justify-content-between mb-2">
        <h2>People</h2>
        <div class="">
            <button type="button" class="btn btn-sm btn-danger me-1" data-bs-toggle="modal" data-bs-target="#createUserModal">
                Create User Account
            </button>
            <button type="button" class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#assignTeacherModal">
               Assign Teacher to Class
            </button>
            <a href="{{ route('finance.index') }}" class="btn btn-sm btn-primary">View All</a>
        </div>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Role</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Class</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $user->role)) }}</td>
                <td>{{ $user->email ?? '—' }}</td>
                <td>{{ $user->phone ?? '—' }}</td>
                <td>{{ optional($user->classLevel)->name ?? '—' }}</td>
                <td>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                    @if(in_array($user->role, ['student', 'non_teaching_staff']))
                    <a href="{{ route('users.idCard', $user) }}" class="btn btn-sm btn-outline-secondary">ID Card</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script>
    (function () {
        const roleSelect = document.querySelector('#createUserModal select[name="role"]');
        const studentFields = document.querySelectorAll('#createUserModal .student-only');

        function toggleFields() {
            const role = roleSelect.value;
            if (role === 'student') {
                studentFields.forEach(el => el.style.display = 'block');
            } else {
                studentFields.forEach(el => el.style.display = 'none');
            }
        }

        if (roleSelect) {
            roleSelect.addEventListener('change', toggleFields);
            document.addEventListener('DOMContentLoaded', toggleFields);
            // initial toggle
            toggleFields();
        }
    })();
</script>
@endsection