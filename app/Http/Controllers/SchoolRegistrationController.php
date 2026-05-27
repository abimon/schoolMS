<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use App\Models\Module;
use App\Models\School;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SchoolRegistrationController extends Controller
{
    protected function ensureCanRegister(): void
    {
        $superAdminExists = User::where('role', 'superadmin')->exists();
        $user = Auth::user();

        if ($superAdminExists && (! $user instanceof User || ! $user->isSuperAdmin())) {
            abort(403);
        }
    }

    public function create()
    {
        $this->ensureCanRegister();

        return view('schools.register', [
            'modules' => Module::all(),
            'curricula' => Curriculum::all(),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureCanRegister();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'modules' => ['required', 'array', 'min:1'],
            'curricula' => ['required', 'array', 'min:1'],
            'administrator.name' => ['required', 'string', 'max:255'],
            'administrator.email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'administrator.phone' => ['required', 'string', 'max:50'],
            'administrator.password' => ['required', 'string', 'min:8'],
        ]);

        $school = School::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . Str::random(4),
            'address' => $data['address'] ?? null,
        ]);

        $school->modules()->sync($data['modules']);
        $school->curricula()->sync($data['curricula']);

        $adminData = $data['administrator'];

        $administrator = User::create([
            'school_id' => $school->id,
            'name' => $adminData['name'],
            'role' => 'administrator',
            'email' => $adminData['email'],
            'phone' => $adminData['phone'],
            'password' => $adminData['password'],
        ]);

        Activity::record($administrator->id, 'school.created', 'School', $school->id, [
            'modules' => $data['modules'],
            'curricula' => $data['curricula'],
        ]);

        return redirect()->route('dashboard')->with('status', 'School registered successfully. Please log in with administrator credentials.');
    }
}
