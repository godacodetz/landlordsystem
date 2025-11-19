<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ✅ import SoftDeletes

class Tenant extends Model
{
    use HasFactory, SoftDeletes;
    protected $primaryKey = 'user_id'; // ⚠️ primary key ni tenant_id
    public $incrementing = true;
    protected $keyType = 'int';
     protected $dates = ['deleted_at'];

    protected $fillable = [
        'user_id',
        'landlord_id',
        'property_id',
        'code_id',
        'name',
        'phone',
        'email',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }
    public function lease()
    {
        return $this->hasOne(Lease::class, 'tenant_id','user_id',  'unit_id');
    }
    public function leases()
{
    return $this->hasMany(Lease::class, 'tenant_id', 'user_id');
}


   public function payments()
{
    return $this->hasManyThrough(
        Payments::class, // model ya mwisho (payments)
        Lease::class,    // model ya kati (leases)
        'tenant_id',     // FK on leases referencing tenants -> leases.tenant_id
        'lease_id',      // FK on payments referencing leases -> payments.lease_id
        'user_id',     // local key on tenants -> tenants.user_id
        'id'             // local key on leases -> leases.id
    );
}

     public function invoices() {
        return $this->hasMany(Invoice::class, 'tenant_id', 'user_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id', 'user_id');
     }

      public function unit()
    {
        return $this->hasOne(Unit::class, 'tenant_id', 'user_id'); // units.tenant_id = tenants.tenant_id
    }

}
