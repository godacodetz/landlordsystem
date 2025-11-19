<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LandlordSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'landlord_id',
        'payment_gateway',
        'payment_config',
        'sms_provider',
        'sms_config',
        'email_provider',
        'email_config',
        'storage_disk',
        'storage_config',
    ];

    protected $casts = [
        'payment_config' => 'array',
        'sms_config'     => 'array',
        'email_config'   => 'array',
        'storage_config' => 'array',
    ];

    public function landlord()
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }
}
