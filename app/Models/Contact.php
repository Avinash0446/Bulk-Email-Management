<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contact extends Model
{
    protected $fillable = [
        'email',
        'custom_fields',
        'status'
    ];

    protected $casts = [
        'custom_fields' => 'array',
    ];

    public function campaignContacts(): HasMany
    {
        return $this->hasMany(CampaignContact::class);
    }
}