<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name', 'email', 'service', 'event_date', 'message',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }
}
