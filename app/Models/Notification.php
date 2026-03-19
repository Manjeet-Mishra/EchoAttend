<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    // Mass assignable fields
    protected $fillable = [
        'title',
        'message',
        'read',
        'user_id',
    ];

    // Relation: Notification belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
