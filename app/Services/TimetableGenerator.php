<?php

namespace App\Services;

use App\Models\School;
use App\Models\Timetable;
// use Illuminate\Support\Collection;

class TimetableGenerator
{
    public static function generate(School $school): int
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $slots = [
            ['08:00:00', '09:00:00'],
            ['09:15:00', '10:15:00'],
            ['10:30:00', '11:30:00'],
            ['12:00:00', '13:00:00'],
            ['13:15:00', '14:15:00'],
        ];

        $subjectAssignments = $school->teacherAssignments()->with(['classLevel', 'subject', 'teacher'])->get();

        if ($subjectAssignments->isEmpty()) {
            return 0;
        }

        Timetable::where('school_id', $school->id)->delete();

        $created = 0;

        $grouped = $subjectAssignments->groupBy(fn ($assignment) => $assignment->class_level_id);

        foreach ($grouped as $classLevelId => $assignments) {
            $dayIndex = 0;
            $slotIndex = 0;

            foreach ($assignments as $assignment) {
                $timetable = Timetable::create([
                    'school_id' => $school->id,
                    'class_level_id' => $classLevelId,
                    'subject_id' => $assignment->subject_id,
                    'teacher_id' => $assignment->teacher_id,
                    'day' => $days[$dayIndex % count($days)],
                    'starts_at' => $slots[$slotIndex][0],
                    'ends_at' => $slots[$slotIndex][1],
                    'room' => null,
                ]);

                $created++;
                $slotIndex++;

                if ($slotIndex >= count($slots)) {
                    $slotIndex = 0;
                    $dayIndex++;
                }
            }
        }

        return $created;
    }
}
