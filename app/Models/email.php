<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    protected $fillable = ['sender_id', 'recipient_email', 'subject', 'body', 'is_read', 'is_starred', 'is_deleted'];
    
    public function sender() {
        return $this->belongsTo(User::class, 'sender_id');
    }
}