<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'landlord_id',
        'name',
        'location',
        'rent_amount',
        'description',
        'max_units',
        'owner_id',
    ];

    /**
     * Rel: Property inamilikiwa na Landlord (User).
     */
    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id', 'id');
    }

    /**
     * Rel: Property inaweza kuwa na Units nyingi.
     */
    public function units()
    {
        return $this->hasMany(Unit::class, 'property_id');
    }

    /**
     * Rel: Property inaweza kuwa na Documents nyingi.
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Rel: Property inaweza kuwa na Leases nyingi.
     */
    public function leases()
    {
        return $this->hasMany(Lease::class);
    }
    
      // Property.php
    public function owner() 
      {
         return $this->belongsTo(User::class, 'owner_id');
     }
    public function invoice() 
      {
         return $this->belongsTo(Invoice::class, 'property_id');
     }
    public function tenants()
    {
        return $this->hasManyThrough(
             User::class,           // Model ya mwisho tunataka kufikia
             Lease::class,          // Intermediate model
                   'property_id',   // Foreign key ya leases inayo-link na property
                   'id',            // Foreign key ya users
                   'id',            // Local key ya property
                   'tenant_id'      // Local key ya lease ku-link na user
             )->where('role', 'tenant'); // Hapa inatumika kwa table ya users
}

}
