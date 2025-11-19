<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Expense extends Model
{
     use HasFactory, SoftDeletes;
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'landlord_id',
        'property_id',
        'lease_id',
        'title',
        'description',
        'amount',
        'type',
        'status',
    ];

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function lease()
    {
        return $this->belongsTo(Lease::class, 'lease_id');
    }
    public function amount() {
        return $this->amount;
    }
    public function unit() 
    {
       return $this->belongsTo(Unit::class);
     }
      public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }
}
