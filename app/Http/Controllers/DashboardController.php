<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\School;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        /** @var \App\Models\User|null $user */
        if ($user->isSuperAdmin()) {
            $school = $user->currentSchool();
            if (! $school) {
                return view('dashboard.superadmin', [
                    'schools' => School::all(),
                    'activeSchoolId' => session('school_context_id'),
                ]);
            }
        } else {
            $school = $user->school;
        }

        $counts = [
            'students' => $school->users()->where('role', 'student')->count(),
            'teachers' => $school->users()->where('role', 'teacher')->count(),
            'staff' => $school->users()->whereIn('role', ['administrator', 'non_teaching_staff'])->count(),
            'timetables' => $school->timetables()->count(),
            'payments' => $school->payments()->count(),
            'teams' => $school->teams()->count(),
        ];

        $activities = Activity::where('school_id', $school->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.home', compact('user', 'school', 'counts', 'activities'));
    }
}
