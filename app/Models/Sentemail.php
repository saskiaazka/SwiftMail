<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SentEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sender_name',
        'to_email',
        'subject',
        'body',
        'attachment_name',
        'has_attachment',
        'status',
        'fail_reason',
    ];

    protected $casts = [
        'has_attachment' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}