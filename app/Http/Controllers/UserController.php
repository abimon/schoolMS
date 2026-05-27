<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ClassLevel;
use App\Models\School;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            return redirect()->route('superadmin.index');
        }

        return view('dashboard.users', [
            'school' => $school,
            'users' => $school->users()->latest()->get(),
            'roles' => ['student', 'parent', 'teacher', 'administrator', 'non_teaching_staff'],
            'subjects' => Subject::all(),
            'classLevels' => ClassLevel::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:student,parent,teacher,administrator,non_teaching_staff'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:8'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'identifier' => ['nullable', 'string'],
            'class_level_id' => ['nullable', 'exists:class_levels,id'],
            'school_id' => ['nullable', 'exists:schools,id'],
            // student specific
            'admission_number' => ['nullable', 'string', 'max:120'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'enrollment_date' => ['nullable', 'date'],
            'relationship' => ['nullable', 'string', 'max:100'],
        ]);

        // Additional role-based rules
        if (($data['role'] ?? null) !== 'student') {
            $request->validate([
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'phone' => ['required', 'string', 'max:50'],
                'password' => ['required', 'string', 'min:8'],
            ]);
        } else {
            // student: require class and admission number
            $request->validate([
                'class_level_id' => ['required', 'exists:class_levels,id'],
                'admission_number' => ['required', 'string', 'max:120', 'unique:users,admission_number'],
            ]);
        }

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            $school = School::find($data['school_id'] ?? null);

            if (! $school) {
                return back()->withErrors(['school_id' => 'A valid school must be selected.']);
            }
        }

        $user = User::create([
            'school_id' => $school->id,
            'class_level_id' => $data['class_level_id'] ?? null,
            'name' => $data['name'],
            'role' => $data['role'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'] ?: null,
            'birth_date' => $data['birth_date'] ?? null,
            'address' => $data['address'] ?? null,
            'identifier' => $data['identifier'] ?? null,
            'admission_number' => $data['admission_number'] ?? null,
            'guardian_name' => $data['guardian_name'] ?? null,
            'guardian_email' => $data['guardian_email'] ?? null,
            'enrollment_date' => $data['enrollment_date'] ?? null,
            'relationship' => $data['relationship'] ?? null,
        ]);

        Activity::record(Auth::id(), 'user.created', 'User', $user->id, ['role' => $user->role, 'class_level_id' => $user->class_level_id]);

        return back()->with('status', 'User created successfully.');
    }

    public function edit(User $user)
    {
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();
        $school = $currentUser?->currentSchool();

        if (! $school || ! $currentUser->canManageSchool($user->school)) {
            abort(403);
        }

        return view('users.edit', [
            'school' => $school,
            'user' => $user,
            'roles' => ['student', 'parent', 'teacher', 'administrator', 'non_teaching_staff'],
            'classLevels' => ClassLevel::all(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();
        $school = $currentUser?->currentSchool();

        if (! $school || ! $currentUser->canManageSchool($user->school)) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:student,parent,teacher,administrator,non_teaching_staff'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:8'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'identifier' => ['nullable', 'string'],
            'class_level_id' => ['nullable', 'exists:class_levels,id'],
            'admission_number' => ['nullable', 'string', 'max:120'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'enrollment_date' => ['nullable', 'date'],
            'relationship' => ['nullable', 'string', 'max:100'],
        ]);
        
        $user->update([
            'class_level_id' => $data['class_level_id'] ?? null,
            'name' => $data['name'],
            'role' => $data['role'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'] ?: $user->password,
            'birth_date' => $data['birth_date'] ?? null,
            'address' => $data['address'] ?? null,
            'identifier' => $data['identifier'] ?? null,
            'admission_number' => $data['admission_number'] ?? $user->admission_number,
            'guardian_name' => $data['guardian_name'] ?? $user->guardian_name,
            'guardian_email' => $data['guardian_email'] ?? $user->guardian_email,
            'enrollment_date' => $data['enrollment_date'] ?? $user->enrollment_date,
            'relationship' => $data['relationship'] ?? $user->relationship,
        ]);

        Activity::record(Auth::id(), 'user.updated', 'User', $user->id, ['role' => $user->role, 'class_level_id' => $user->class_level_id]);

        return redirect()->route('users.index')->with('status', 'User profile updated successfully.');
    }

    public function idCard(User $user)
    {
        if (! in_array($user->role, ['student', 'non_teaching_staff'])) {
            abort(403);
        }

        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();

        if (! $currentUser || ! $currentUser->canManageSchool($user->school)) {
            abort(403);
        }

        return view('users.id-card', compact('user'));
    }

    public function assignTeacher(Request $request)
    {
        $data = $request->validate([
            'teacher_id' => ['required', 'exists:users,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'class_level_id' => ['required', 'exists:class_levels,id'],
        ]);

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            return back()->withErrors(['school_id' => 'A valid school must be selected to assign teachers.']);
        }

        $assignment = TeacherAssignment::updateOrCreate([
            'school_id' => $school->id,
            'teacher_id' => $data['teacher_id'],
            'subject_id' => $data['subject_id'],
            'class_level_id' => $data['class_level_id'],
        ]);

        Activity::record(Auth::id(), 'teacher.assigned', 'TeacherAssignment', $assignment->id, $data);

        return back()->with('status', 'Teacher assignment recorded.');
    }
}
