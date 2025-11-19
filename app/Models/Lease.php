<?php

namespace App\Models;
use Carbon\Carbon;
use App\Models\Payments;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lease extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'leases';

    protected $fillable = [
        'tenant_id',
        'landlord_id',
        'unit_id',
        'property_id',
        'rent',
        'start_date',
        'end_date',
        'status',
        'contract_file'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected $dates = ['tenant_id', 'property_id','start_date', 'end_date'];


    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
    
    public function tenant()
    {
        
        
        return $this->belongsTo(User::class, 'tenant_id');
    }

    
    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    
    public function payments()
    {
        return $this->hasMany(Payments::class, 'lease_id'); // hakikisha model yako ni singular Payment
    }

    
    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'lease_id');
    }



public function calculateBalance()
{
    // Basic guards
    if (!$this->start_date || !$this->end_date) {
        return 0;
    }

    $start = Carbon::parse($this->start_date);
    $end = Carbon::parse($this->end_date);

    if ($end->lessThan($start)) {
        return 0;
    }

    // Inclusive months (original approach)
    $months = $start->diffInMonths($end) + 1;

    // Alternatively: prorated months based on days (uncomment if you want prorating)
    // $totalDays = $start->diffInDays($end) + 1;
    // $avgDaysPerMonth = 30.4375; // or derive from start/end months
    // $months = $totalDays / $avgDaysPerMonth;

    $expected = ($this->rent ?? 0) * $months;

    // Safer: fetch payments by lease_id directly (so no dependency on tenant relation)
    $paid = Payments::where('lease_id', $this->id)
        ->where('status', 'paid')
        // ->where('type', 'rent') // optionally filter by payment type
        ->sum('amount');

    // Normalize deposit field name(s)
    $deposit = $this->unit->deposit_amount ?? $this->deposit ?? 0;

    $balance = $paid - $deposit;

    // Round to 2 decimals
    return round($balance, 2);
}
 public function lease()
    {
        return $this->hasOne(Lease::class, 'unit_id', 'id')
                    ->where('tenant_id', $this->tenant_id) // lease inayoendana na tenant huyu
                    ->latestOfMany(); // kupata lease ya mwisho ikiwa zinazoendelea
    }

}
