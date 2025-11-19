<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceRequest extends Model
{
    use HasFactory , SoftDeletes;
    protected $table = 'maintenance_reports';
    protected $fillable = [
        'property_id',
        'tenant_id',
        'unit_id',
        'title',
        'reported_by',
        'lease_id', 
        'description',
        'status', // pending, in_progress, completed
        'amount',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }
}
