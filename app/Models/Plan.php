<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'price', 'duration', 'description'
    ];

    // Plan inaweza kuwa na invoices nyingi
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

public function payments() {
    return $this->hasManyThrough(\App\Models\Payments::class, Invoice::class);
}

}
