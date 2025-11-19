<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory ;
     use SoftDeletes;

    protected $fillable = [
        'property_id', 
        'landlord_id',
         'name',
          'file_path',
           'tenant_id',
           
        ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }
     public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }
}
