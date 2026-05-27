@extends('layouts.app')

@section('content')
    <div class="card mb-2">
        <h1>Edit User Profile</h1>
        <p>Update contact details, role, class, and user profile information.</p>
    </div>

    <div class="card mb-2">
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label>Name</label>
                    <input class="form-control" type="text" name="name" value="{{ old('name', $user->name) }}" required />
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select class="form-select" name="role" required>
                        @foreach($roles as $role)
                            <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucfirst(str_replace('_', ' ', $role)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" />
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input class="form-control" type="text" name="phone" value="{{ old('phone', $user->phone) }}" />
                </div>
                <div class="form-group">
                    <label>Class</label>
                    <select class="form-select" name="class_level_id">
                        <option value="">-- Select class --</option>
                        @foreach($classLevels as $classLevel)
                            <option value="{{ $classLevel->id }}" @selected(old('class_level_id', $user->class_level_id) == $classLevel->id)>{{ $classLevel->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Birth date</label>
                    <input class="form-control" type="date" name="birth_date" value="{{ old('birth_date', optional($user->birth_date)->toDateString()) }}" />
                </div>
                <div class="form-group student-only" style="display: none;">
                    <label>Admission Number</label>
                    <input class="form-control" type="text" name="admission_number" value="{{ old('admission_number', $user->admission_number) }}" />
                </div>
                <div class="form-group student-only" style="display: none;">
                    <label>Enrollment Date</label>
                    <input class="form-control" type="date" name="enrollment_date" value="{{ old('enrollment_date', optional($user->enrollment_date)->toDateString()) }}" />
                </div>
                <div class="form-group student-only" style="display: none;">
                    <label>Guardian Name</label>
                    <input class="form-control" type="text" name="guardian_name" value="{{ old('guardian_name', $user->guardian_name) }}" />
                </div>
                <div class="form-group student-only" style="display: none;">
                    <label>Guardian Email</label>
                    <input class="form-control" type="email" name="guardian_email" value="{{ old('guardian_email', $user->guardian_email) }}" />
                </div>
                <div class="form-group student-only" style="display: none;">
                    <label>Relationship</label>
                    <input class="form-control" type="text" name="relationship" value="{{ old('relationship', $user->relationship) }}" />
                </div>
                <div class="form-group">
                    <label>Identifier</label>
                    <input class="form-control" type="text" name="identifier" value="{{ old('identifier', $user->identifier) }}" />
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea class="form-control" name="address">{{ old('address', $user->address) }}</textarea>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input class="form-control" type="password" name="password" />
                    <small class="small">Leave blank to keep the current password.</small>
                </div>
            </div>

            <div class="mt-3 text-end">
                <button class="button" type="submit">Save Profile</button>
            </div>
        </form>
    </div>
    <script>
        (function () {
            const roleSelect = document.querySelector('select[name="role"]');
            const studentFields = document.querySelectorAll('.student-only');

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
                toggleFields();
            }
        })();
    </script>
@endsection
