<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    protected $fillable = [
        'campaign_id',
        'contact_id',
        'provider',
        'status',
        'response',
    ];

    protected $casts = [
        'response' => 'array',
    ];
}
