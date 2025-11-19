<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Messages extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sender_id', 'receiver_id', 'body', 'read', 'lease_id','read_at', 'ticket_id',
    ];

    // Sms imetumwa na user
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Sms inapokelewa na user
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function lease() {
        return $this->belongsTo(Lease::class);
    }

    // ✅ Relation ya user inayotumika kwenye support ticket replies
    public function user()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
