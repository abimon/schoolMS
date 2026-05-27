<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Account;
use App\Models\ClassLevel;
use App\Models\User;

class AccountCharge extends Model
{
    use HasFactory;

    protected $table = 'account_charges';
    protected $fillable = [
        'school_id',
        'account_id',
        'student_id',
        'class_level_id',
        'amount',
        'status',
        'due_at',
        'paid_at',
        'receipt_serial',
        'logged_by',
        'notes',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function classLevel()
    {
        return $this->belongsTo(ClassLevel::class, 'class_level_id');
    }

    public function logger()
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}
