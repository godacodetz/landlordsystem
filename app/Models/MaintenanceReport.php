<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceReport extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'lease_id',
        'property_id',
        'reported_by',  
        'title',
        'unit_id',
        'description',
        'priority',
        'status',
        'amount',
    ];

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
     public function reporter() {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
