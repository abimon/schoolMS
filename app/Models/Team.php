<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'name',
        'category',
        'coach_id',
        'description',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'team_members')->withTimestamps()->withPivot('role');
    }
}
