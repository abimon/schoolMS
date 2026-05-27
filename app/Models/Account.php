<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ClassLevel;
use App\Models\AccountCharge;

class Account extends Model
{
    use HasFactory;

    protected $table = 'accounts';
    protected $fillable = [
        'school_id',
        'name',
        'code',
        'amount',
        'schedule',
        'scope',
        'frequency',
        'description',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function classLevels()
    {
        return $this->belongsToMany(ClassLevel::class, 'account_class_level');
    }

    public function charges()
    {
        return $this->hasMany(AccountCharge::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
