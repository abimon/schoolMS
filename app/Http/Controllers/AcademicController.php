<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Exam;
use App\Models\TeacherEvaluation;
use App\Services\TimetableGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            return redirect()->route('superadmin.index');
        }

        return view('dashboard.academics', [
            'school' => $school,
            'timetables' => $school->timetables()->with(['classLevel', 'subject', 'teacher'])->latest()->limit(20)->get(),
            'exams' => Exam::where('school_id', $school->id)->latest()->limit(10)->get(),
            'evaluations' => TeacherEvaluation::where('school_id', $school->id)->latest()->limit(10)->get(),
        ]);
    }

    public function generateTimetable(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $school = $user?->currentSchool();

        if (! $school) {
            return redirect()->route('superadmin.index');
        }
        $count = TimetableGenerator::generate($school);

        Activity::record(Auth::id(), 'timetable.generated', 'School', $school->id, ['count' => $count]);

        return back()->with('status', "Generated {$count} timetable entries.");
    }
}
