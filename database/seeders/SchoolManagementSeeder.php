<?php

namespace Database\Seeders;

use App\Models\ClassLevel;
use App\Models\Curriculum;
use App\Models\GradingCriterion;
use App\Models\Module;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class SchoolManagementSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            ['name' => 'User Module', 'slug' => 'user-module', 'description' => 'Manage students, parents, teachers, administrators and staff.'],
            ['name' => 'Academics', 'slug' => 'academics', 'description' => 'School timetables, exams and teacher evaluations.'],
            ['name' => 'Finance', 'slug' => 'finance', 'description' => 'Accounts, payments and fee management.'],
            ['name' => 'Co-curricular Activities', 'slug' => 'co-curricular', 'description' => 'Track school teams and clubs.'],
        ];

        foreach ($modules as $module) {
            Module::updateOrCreate(['slug' => $module['slug']], $module);
        }

        $curricula = [
            ['name' => '8-4-4', 'slug' => '8-4-4', 'description' => 'Standard curriculum followed by most schools.'],
            ['name' => 'CBE', 'slug' => 'cbe', 'description' => 'Compitency-based education curriculum focused on skills development.'],
            ['name' => 'IBDP', 'slug' => 'ibdp', 'description' => 'International Baccalaureate Diploma Programme curriculum.'],
            ['name' => 'IGCSE', 'slug' => 'igcse', 'description' => 'International General Certificate of Secondary Education curriculum.'],
            ['name' => 'Cambridge IGCSE', 'slug' => 'cambridge-igcse', 'description' => 'Cambridge-based IGCSE curriculum.'],
        ];

        foreach ($curricula as $curriculum) {
            Curriculum::updateOrCreate(['slug' => $curriculum['slug']], $curriculum);
        }

        $classes = [
            ['name' => 'Grade 1', 'code' => 'G1'],
            ['name' => 'Grade 2', 'code' => 'G2'],
            ['name' => 'Grade 3', 'code' => 'G3'],
            ['name' => 'Grade 4', 'code' => 'G4'],
            ['name' => 'Grade 5', 'code' => 'G5'],
        ];

        foreach ($classes as $class) {
            ClassLevel::updateOrCreate(['code' => $class['code']], $class);
        }

        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH'],
            ['name' => 'English', 'code' => 'ENG'],
            ['name' => 'Science', 'code' => 'SCI'],
            ['name' => 'History', 'code' => 'HIST'],
            ['name' => 'Physical Education', 'code' => 'PE'],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(['code' => $subject['code']], $subject);
        }

        $criteria = [
            ['grade' => 'A', 'min_score' => 75, 'max_score' => 100, 'notes' => 'Excellent'],
            ['grade' => 'B', 'min_score' => 60, 'max_score' => 74, 'notes' => 'Good'],
            ['grade' => 'C', 'min_score' => 50, 'max_score' => 59, 'notes' => 'Satisfactory'],
            ['grade' => 'D', 'min_score' => 40, 'max_score' => 49, 'notes' => 'Needs improvement'],
            ['grade' => 'F', 'min_score' => 0, 'max_score' => 39, 'notes' => 'Fail'],
        ];

        foreach ($criteria as $criterion) {
            GradingCriterion::updateOrCreate(['grade' => $criterion['grade']], $criterion);
        }
        User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('Admin@123!'),
                'role' => 'superadmin',
            ]
        );
        
    }
}
