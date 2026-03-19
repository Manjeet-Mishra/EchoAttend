<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConveyanceRequest extends Model
{
    protected $fillable = [
    'user_id',
    'from_date',
    'to_date',
    'total_amount',
    'type',
    'status',
    'manager_id',
    'manager_reject_reason',
    'accountant_id',
    'accountant_approved_at',
    'rejected_reason',
    'paid_amount',
    'payment_date',
    'paid_by'
];

    /* ---------------- Relationships ---------------- */

    public function items()
    {
        return $this->hasMany(ConveyanceItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function accountant()
    {
        return $this->belongsTo(User::class, 'accountant_id');
    }
    public function paidBy()
{
    return $this->belongsTo(User::class, 'paid_by');
}
}