<?php

namespace App\Jobs;

use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendCampaignJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $campaignId;

    public function __construct(int $campaignId)
    {
        $this->campaignId = $campaignId;
    }

    public function handle(): void
    {
        Log::info('Inside SendCampaignJob', [
            'campaign_id' => $this->campaignId,
        ]);

        $campaign = Campaign::find($this->campaignId);

        if (! $campaign) {

            Log::error('Campaign not found', [
                'campaign_id' => $this->campaignId,
            ]);

            return;
        }

        Contact::chunkById(100, function ($contacts) use ($campaign) {

            foreach ($contacts as $contact) {

                CampaignContact::firstOrCreate(
                    [
                        'campaign_id' => $campaign->id,
                        'contact_id' => $contact->id,
                    ],
                    [
                        'status' => 'pending',
                    ]
                );

                SendEmailJob::dispatch(
                    $campaign->id,
                    $contact->id
                );
            }
        });
    }
}