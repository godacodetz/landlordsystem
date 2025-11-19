<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    public function scopeFilter($query, $property_id = null, $location = null, $month = null, $year = null)
    {
        if ($property_id) {
            $query->where('property_id', $property_id);
        }

        if ($location) {
            $query->where('location', 'like', '%' . $location . '%');
        }

        if ($month) {
            $query->whereMonth('date', $month); // assuming 'date' column exists
        }

        if ($year) {
            $query->whereYear('date', $year);
        }

        return $query;
    }
}
