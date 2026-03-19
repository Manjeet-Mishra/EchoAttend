<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShiftGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_name',
        'start_time',
        'end_time',
        'company_code',
        'created_by',
    ];

    // 👇 Relationship: one shift group has many week-offs
    public function weekOffs()
    {
        return $this->hasMany(WeekOff::class, 'group_id');
    }
}
