<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'status',
        'is_testimonial'
    ];

    protected $casts = [
        'status' => 'boolean',
        'is_testimonial' => 'boolean'
    ];
}
