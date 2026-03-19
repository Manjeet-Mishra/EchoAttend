<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeekOff extends Model
{
    use HasFactory;

    protected $table = 'week_offs';

    protected $fillable = [
        'date',
        'day',
        'occasion',
        'company_code',
        'added_by',
        'group_id', // 👈 add this line
    ];

    /**
     * Accessor: Formatted date
     */
    public function getFormattedDateAttribute()
    {
        return \Carbon\Carbon::parse($this->date)->format('d M Y');
    }

    /**
     * Relation: admin who added this week off
     */
    public function addedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'added_by');
    }

    /**
     * Relation: shift group this week off belongs to
     */
    public function group()
    {
        return $this->belongsTo(\App\Models\ShiftGroup::class, 'group_id');
    }
}
