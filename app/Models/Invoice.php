<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Invoice extends Model
{
    use HasFactory , softDeletes;

    protected $fillable = [
        'user_id', 
        'lease_id',
        'tenant_id',
        'property_id',
        'landlord_id',
        'amount',   // jumla ya invoice
        'balance',  // salio linalobaki
        'status', 
        'reference', 
        'type', 
        'invoice_date', 
        'due_date',
        'payment_type',
    ];

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    // Relationship na Property
    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id');
    }

    public function landlord()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payments::class, 'invoice_id');
    }

    // Jumla ya malipo yaliyofanyika
    public function getPaidAmountAttribute()
    {
        return $this->payments()->sum('amount');
    }

    // Balance halisi ikihesabiwa kwa live data (override DB balance)
    public function getRealBalanceAttribute()
    {
        return $this->amount - $this->paid_amount;
    }

 public function tenant()
{
    //return $this->lease?->tenant;
    //Direct relationship kupitia lease_id
    return $this->belongsTo(tenant::class, 'tenant_id', 'user_id');
}


    // Invoice.php
    public function plan() {
        return $this->belongsTo(Plan::class);
     }

     // 🔹 Invoice inahusiana na Unit
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

}
