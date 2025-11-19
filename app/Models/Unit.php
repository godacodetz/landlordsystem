<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ✅ import SoftDeletes
class Unit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_id', 'unit_number', 'rent_amount', 'deposit_amount', 'is_occupied', 'name', 'tenant_id'
    ];
     protected $dates = ['deleted_at'];
    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function leases()
    {
        return $this->hasMany(Lease::class, 'unit_id', 'id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'user_id');
    }
    
    public function invoices()
    {
       return $this->hasManyThrough(
             Invoice::class,  // Model ya mwisho
             Lease::class,    // Intermediate model
             'unit_id',       // Foreign key kwenye leases table inayo refer Unit
             'lease_id',      // Foreign key kwenye invoices table inayo refer Lease
             'id',            // Local key ya Unit
             'id'             // Local key ya Lease
          );
      }


    public function payments()
    {
        return $this->hasManyThrough(
            Payments::class, // model ya mwisho
            Lease::class,    // model ya kati
            'unit_id',       // foreign key kwenye leases
            'lease_id',      // foreign key kwenye payments
            'id',            // local key ya units
            'id'             // local key ya leases
        );
    }
    public function activeLease()
{
    return $this->hasOne(Lease::class, 'unit_id', 'id')
                ->where('end_date', '>=', now())
                ->orderBy('start_date', 'desc');
}

/**
 * Optional: latest lease (even if expired)
 */
public function latestLease()
{
    return $this->hasOne(Lease::class, 'unit_id', 'id')->latest('start_date');
}
}
