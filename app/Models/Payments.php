<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payments extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id',
        'lease_id',
        'plan_id',
        'landlord_id',
        'invoice_id',
        'amount',
        'type', // 'nyumba' or 'system'
        'method',
        'txn_ref',
        'property_id',
        'description',
        'paid_at',
        'status', // 'due', 'checkout'
        'due_date',
        'created_at',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }
    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function lease()
    {
        return $this->belongsTo(Lease::class, 'lease_id');
    }
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
     public function units() {
        return $this->hasMany(Unit::class);
    }
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }


}
