<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'status',
        'checkin_time',
        'checkout_time',
        'approved_by',
        'location_lat',
        'location_lng',
        'photo_path',
        'eight_hour_lat',
        'eight_hour_lng',
        'is_auto_checkout',
        'checkin_lat',
        'checkin_lng',
        'checkin_photo',
        'checkout_lat',
        'checkout_lng',
        'checkout_photo',
    ];

    protected $casts = [
        'date'             => 'date',
        'checkin_time'     => 'datetime:H:i',
        'checkout_time'    => 'datetime:H:i',
        'is_auto_checkout' => 'boolean',
    ];

    protected $appends = [
        'checkin_photo_url',
        'checkout_photo_url',
        'photo_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeNeedsCheckoutReminder($query, $hours = 10)
    {
        $threshold = Carbon::now()->subHours($hours);

        return $query->whereNull('checkout_time')
            ->whereNotNull('checkin_time')
            ->where('checkin_time', '<=', $threshold);
    }

    public function getCheckinPhotoUrlAttribute()
    {
        return $this->makeAssetUrl($this->checkin_photo);
    }

    public function getCheckoutPhotoUrlAttribute()
    {
        return $this->makeAssetUrl($this->checkout_photo);
    }

    public function getPhotoUrlAttribute()
    {
        if ($this->checkin_photo) {
            return $this->checkin_photo_url;
        }
        if ($this->checkout_photo) {
            return $this->checkout_photo_url;
        }
        if ($this->photo_path) {
            return $this->makeAssetUrl($this->photo_path);
        }
        return null;
    }

    protected function makeAssetUrl($path)
    {
        if (empty($path)) return null;

        if (preg_match('/^(https?:)?\/\//i', trim($path))) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}
