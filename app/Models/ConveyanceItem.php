<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConveyanceItem extends Model
{
    protected $fillable = [
        'conveyance_request_id',
        'travel_date',
        'from_location',
        'to_location',
        'purpose',
        'mode_of_transport',
        'kilometer',
        'amount',
        'remark',
        'attachment',
        'locked'
    ];

    public function request()
    {
        return $this->belongsTo(ConveyanceRequest::class, 'conveyance_request_id');
    }
}
