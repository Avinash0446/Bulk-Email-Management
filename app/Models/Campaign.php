<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = ['name', 'template_id', 'status', 'scheduled_at'];

    public function campaignContacts()
    {
        return $this->hasMany(CampaignContact::class);
    }

    public function contacts()
    {
        return $this->belongsToMany(Contact::class, 'campaign_contacts')
            ->withPivot([
                'status',
                'provider_message_id',
                'error_message',
                'sent_at',
            ])
            ->withTimestamps();
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
