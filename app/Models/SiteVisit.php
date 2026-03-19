<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteVisit extends Model
{
    use HasFactory;

    protected $table = 'site_visits';

    protected $fillable = [
        'user_id',
        'visit_date',
        'in_time',
        'out_time',
        'doc_img',
        'location_in',
        'location_out',
        'description',
        'complain_number',
        'in_image',
        'out_image',
        'checkin_mode',
        'device_info',
        'ip_address',
        'validation_flag',
        'status',
        'site_name',
    ];

    /**
     * Relationship: One SiteVisit belongs to one User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
