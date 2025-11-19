<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'subject', 'message', 'status'
    ];

    // Relationship na user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship na messages (ikiwa una model ya Message)
    public function messages()
    {
        return $this->hasMany(Message::class, 'ticket_id');
    }
}
