<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassLevel extends Model
{
    use HasFactory;

    protected $table = 'class_levels';

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    public function curriculumSubjects()
    {
        return $this->hasMany(CurriculumSubject::class, 'class_level_id');
    }
}
