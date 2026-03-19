<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_code',
        'phone',
        'address',
        'department',
        'designation',
        'joining_date',
        'employment_type',
        'blood_group',
        'dob',
        'gender',
        'emergency_contact',
        'status',
        'role',
        'basic_salary',
        'bank_account',
        'ifsc_code',
    ];

    // Relation to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
