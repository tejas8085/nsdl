<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'iname',
        'email',
        'phone',
        'password',
        'role',
        'parent_id',
        'company_name',
        'domain_name',
        'permissions',
        'services',
        'subservices',
        'setup_cost',
        'advance_payment',
        'designation', 
    'discount_type',
    'discount_value',
    'payable_amount',
    'kyc_status',
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'permissions' => 'array',
        'discount_value' => 'decimal:2',
    'setup_cost' => 'decimal:2',
    'payable_amount' => 'decimal:2',
    ];

    // Role helpers
    public function isSuperadmin() { return $this->role === 'superadmin'; }
    public function isReseller()   { return $this->role === 'reseller'; }
    public function isEnduser()    { return $this->role === 'enduser'; }
    public function isStaff()      { return $this->role === 'staff'; }
    public function isLegal()      { return $this->role === 'legal'; }
    public function isAccount()    { return $this->role === 'account'; }
    public function isSupport()    { return $this->role === 'support'; }

    // Relationships
    public function endUserOnboarding()
    {
        return $this->hasOne(EndUserOnboarding::class, 'user_id');
    }

    public function endusers()
    {
        return $this->hasMany(User::class,'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id'); 
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_user', 'user_id', 'service_id');
    }

    public function hasService($service)
    {
        if (is_numeric($service)) {
            return $this->services->contains('id', $service);
        }
        return $this->services->contains('slug', $service);
    }
public function esignRequests()
{
    return $this->hasMany(\App\Models\EsignRequest::class);
}

public function latestEsignRequest()
{
    return $this->hasOne(\App\Models\EsignRequest::class)->latestOfMany();
}


 public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // Get the RM assigned to this enduser
    public function rm()
    {
        return $this->belongsTo(User::class, 'rm_id');
    }
    
    public function assignedEndUsers()
{
    return $this->hasMany(User::class, 'rm_id'); // End users assigned to this staff
}

public function permissions()
{
    return $this->belongsToMany(Permission::class, 'user_permissions', 'user_id', 'permission_id');
}


public function hasPermission($slug)
{
    return $this->permissions->pluck('slug')->contains($slug);
}

public function kycExecutive()
{
    return $this->belongsTo(User::class, 'kyc_exec_id');
}
public function hasRole($roles)
{
    if (is_array($roles)) {
        return in_array($this->role, $roles);
    }

    return $this->role === $roles;
}

}
