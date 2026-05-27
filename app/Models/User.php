<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\ClassLevel;
use App\Models\AccountCharge;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $table = 'users';
    protected $fillable = [
        'school_id',
        'class_level_id',
        'admission_number',
        'guardian_name',
        'guardian_email',
        'enrollment_date',
        'relationship',
        'name',
        'role',
        'email',
        'phone',
        'birth_date',
        'address',
        'identifier',
        'profile_data',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        'profile_data' => 'array',
        'password' => 'hashed',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function parents()
    {
        return $this->belongsToMany(User::class, 'student_parent', 'student_id', 'parent_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'student_parent', 'parent_id', 'student_id');
    }

    public function teacherAssignments()
    {
        return $this->hasMany(TeacherAssignment::class, 'teacher_id');
    }

    public function paymentsLogged()
    {
        return $this->hasMany(Payment::class, 'logged_by');
    }

    public function studentPayments()
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    public function staffPayments()
    {
        return $this->hasMany(Payment::class, 'staff_id');
    }

    public function classLevel()
    {
        return $this->belongsTo(ClassLevel::class);
    }

    public function charges()
    {
        return $this->hasMany(AccountCharge::class, 'student_id');
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_members')->withTimestamps()->withPivot('role');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role == 'superadmin';
    }

    public function currentSchool(): ?School
    {
        if ($this->isSuperAdmin()) {
            $schoolId = session('school_context_id');

            return $schoolId ? School::find($schoolId) : null;
        }

        return $this->school;
    }

    public function canManageSchool(?School $school): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $school && $this->school_id === $school->id;
    }
}
