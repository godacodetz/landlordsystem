<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'location',
        'phone',
        'busness_name',
        'code_id',
        'about',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Automatically hash password if not hashed
     */
    public function setPasswordAttribute($password)
    {
        if (strlen($password) !== 60 || !preg_match('/^\$2y\$/', $password)) {
            $this->attributes['password'] = bcrypt($password);
        } else {
            $this->attributes['password'] = $password;
        }
    }

    /**
     * Relations
     */

    // Tenant has leases
    public function leases()
    {
        return $this->hasMany(Lease::class, 'tenant_id');
    }

    // Landlord has properties
    public function properties()
    {
        return $this->hasMany(Property::class, 'landlord_id');
    }

    // Tenant's payments
    public function payments()
    {
        return $this->hasMany(Payments::class, 'tenant_id');
    }

    // Tenant info (optional extra table)
    public function tenantInfo()
    {
        return $this->hasOne(Tenant::class, 'user_id');
    }

    // Shared landlords for this tenant
    public function sharedLandlords()
    {
        return $this->belongsToMany(
            User::class,       // related model (User as landlord)
            'landlord_user',   // pivot table
            'user_id',         // foreign key on pivot (tenant_id)
            'landlord_id'      // related key on pivot
        )->where('role', 'landlord')
         ->withPivot('code_id');
    }

    /**
     * Helper relations (optional)
     */

    // If you need a direct "landlord" link for this tenant
    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id')->where('role', 'landlord');
    }

    // If you need a direct "tenant" link (rarely used)
    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id')->where('role', 'tenant');
    }
}
