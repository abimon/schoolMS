<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CocurricularController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            return redirect()->route('superadmin.index');
        }

        return view('dashboard.cocurricular', [
            'school' => $school,
            'teams' => $school->teams()->with('members')->get(),
        ]);
    }

    public function storeTeam(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            return redirect()->route('superadmin.index');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'coach_id' => ['nullable', 'exists:users,id'],
            'description' => ['nullable', 'string'],
        ]);

        $team = Team::create([
            'school_id' => $school->id,
            'name' => $data['name'],
            'category' => $data['category'] ?? null,
            'coach_id' => $data['coach_id'] ?? null,
            'description' => $data['description'] ?? null,
        ]);

        Activity::record( Auth::id(), 'team.created', 'Team', $team->id, [
            'category' => $team->category,
        ]);

        return back()->with('status', 'Team or club created.');
    }
}
