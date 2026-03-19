<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'organisation_name',
        'referral_code',
        'company_code',   // unique code for each company
        'sharing_code',   // for revenue sharing / referral
        'contact_email',
        'contact_phone',
        'password',
    ];

    /**
     * ✅ Relation: An organisation has many users
     */
    public function users()
    {
        return $this->hasMany(User::class, 'company_id');
    }
}
