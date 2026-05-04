<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Draft extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sender_name',
        'subject',
        'recipients',
    ];

    protected $casts = [
        'recipients' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}