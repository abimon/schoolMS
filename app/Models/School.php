<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $table = 'schools';
    protected $fillable = [
        'name',
        'slug',
        'address',
        'phone',
        'email',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'school_module');
    }

    public function curricula()
    {
        return $this->belongsToMany(Curriculum::class, 'school_curriculum');
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
