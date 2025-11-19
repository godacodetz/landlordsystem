<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'link', 'user_id', 'read_at'
    ];

    // optional: calculate time ago
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}
