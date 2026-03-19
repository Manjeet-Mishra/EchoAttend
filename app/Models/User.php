<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',           // ✅ added
        'status',         // ✅ added
        'phone',          // ✅ for WhatsApp reminders
        'company_code',   // ✅ new field added
        'sharing_code',   // ✅ add this
        'admin_level',    // ✅ added for Head/Admin power
        'annual_leave',
        'remaining_leave'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationship: user -> attendances
     */
    public function attendances()
{
    return $this->hasMany(\App\Models\Attendance::class, 'user_id');
}


    /**
     * Relationship: user -> organisation (via company_code)
     */
    public function organisation()
    {
        return $this->belongsTo(\App\Models\Organisation::class, 'company_code', 'company_code');
    }

    /**
     * ✅ Check if user is Head Admin
     */
    public function isHeadAdmin()
    {
        return $this->role === 'admin' && $this->admin_level === 'head';
    }

    /**
     * ✅ Check if user is Level-1 Admin
     */
    public function isLevelOneAdmin()
    {
        return $this->role === 'admin' && $this->admin_level === 'level_1';
    }

    /**
     * ✅ Check if user can approve leave
     */
    public function canApproveLeave()
    {
        return $this->isHeadAdmin() || $this->isLevelOneAdmin();
    }

    /**
     * Relationship: user -> site visits
     */
    public function siteVisits()
    {
        return $this->hasMany(SiteVisit::class, 'user_id');
    }

    public function hasSiteVisitToday(): bool
    {
        return $this->siteVisits()
                    ->whereDate('visit_date', now()->toDateString())
                    ->exists();
    }

    /**
     * ✅ Relationship: Manager → Employees they manage
     */
    public function managedEmployees()
{
    return $this->belongsToMany(User::class, 'manager_employee', 'manager_id', 'employee_id')
                ->select('users.id', 'users.name', 'users.email');
}


    /**
     * ✅ Relationship: Employee → Their Manager(s)
     */
    public function managers()
    {
        return $this->belongsToMany(User::class, 'manager_employee', 'employee_id', 'manager_id');
    }

    /**
     * ✅ Helper: Check if this user is a manager
     */
    public function isManager()
    {
        return $this->role === 'manager';
    }

}
