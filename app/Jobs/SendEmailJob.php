<?php

namespace App\Jobs;

use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Contact;
use App\Models\EmailLog;
use App\Services\EmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $campaignId,
        public int $contactId
    ) {
    }

    public function handle(EmailService $emailService): void
    {
        try {

            $campaign = Campaign::with('template')
                ->findOrFail($this->campaignId);

            $contact = Contact::findOrFail($this->contactId);

            $template = $campaign->template;

            $replacements = [];

            foreach (($contact->custom_fields ?? []) as $key => $value) {
                $replacements['{{' . $key . '}}'] = $value;
            }

            $replacements['{{email}}'] = $contact->email;

            $body = strtr($template->body, $replacements);

            $messageId = $emailService->send(
                $contact->email,
                $template->subject,
                $body
            );
            Log::info('ids', [
                'campaign_id' => $campaign->id,
                'contact_id' => $contact->id,
            ]);
            CampaignContact::where([
                'campaign_id' => $campaign->id,
                'contact_id' => $contact->id,
            ])->update([
                        'status' => 'sent',
                        'provider_message_id' => $messageId,
                        'sent_at' => now(),
                        'error_message' => null,
                    ]);

            Log::info('Before EmailLog');

            EmailLog::create([
                'campaign_id' => $campaign->id,
                'contact_id' => $contact->id,
                'provider' => config('mail.default'),
                'status' => 'failed',
                'response' => [
                    'error' => null,
                ],
            ]);

            Log::info('After EmailLog');

        } catch (\Exception $e) {

            Log::error('Email sending failed', [
                'campaign_id' => $campaign->id,
                'contact_id' => $contact->id,
                'error' => $e->getMessage(),
            ]);

            CampaignContact::where([
                'campaign_id' => $campaign->id,
                'contact_id' => $contact->id,
            ])->update([
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);

            try {

                EmailLog::create([
                    'campaign_id' => $this->campaignId,
                    'contact_id' => $this->contactId,
                    'provider' => config('mail.default'),
                    'status' => 'failed',
                    'response' => [
                        'error' => $e->getMessage(),
                    ],
                ]);

            } catch (\Exception $logException) {

                Log::error('Failed to insert email log', [
                    'campaign_id' => $this->campaignId,
                    'contact_id' => $this->contactId,
                    'error' => $logException->getMessage(),
                ]);
            }
        }
    }
}