<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    protected function authorizeSuperAdmin(): void
    {
        $user = Auth::user();

        if (! $user instanceof User || ! $user->isSuperAdmin()) {
            abort(403);
        }
    }

    public function index()
    {
        $this->authorizeSuperAdmin();

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        return view('dashboard.superadmin', [
            'schools' => School::withCount('users')->get(),
            'activeSchoolId' => session('school_context_id'),
            'currentSchool' => $user?->currentSchool(),
        ]);
    }

    public function operateSchool(School $school)
    {
        $this->authorizeSuperAdmin();

        session(['school_context_id' => $school->id]);

        Activity::record(Auth::id(), 'superadmin.selected_school', 'School', $school->id, [
            'school' => $school->name,
        ]);

        return redirect()->route('dashboard')->with('status', "Operating as administrator for {$school->name}.");
    }

    public function clearContext()
    {
        $this->authorizeSuperAdmin();

        session()->forget('school_context_id');

        return redirect()->route('superadmin.index')->with('status', 'Super admin context cleared.');
    }

    public function storeSchoolAdmin(Request $request)
    {
        $this->authorizeSuperAdmin();

        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $school = School::findOrFail($data['school_id']);

        $admin = User::create([
            'school_id' => $school->id,
            'name' => $data['name'],
            'role' => 'administrator',
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
        ]);

        Activity::record(Auth::id(), 'school.admin.created', 'User', $admin->id, [
            'school' => $school->name,
            'email' => $admin->email,
        ]);

        return back()->with('status', "Administrator created for {$school->name}.");
    }
}
