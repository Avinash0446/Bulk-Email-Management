<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Contact;
use App\Models\CampaignContact;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $totalContacts = Contact::count();
        $totalCampaigns = Campaign::count();
        $emailsSent = CampaignContact::whereNotNull('sent_at')->count();
        $failedEmails = CampaignContact::whereNotNull('error_message')->count();
        $recentCampaigns = Campaign::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalContacts',
            'totalCampaigns',
            'emailsSent',
            'failedEmails',
            'recentCampaigns'
        ));
    }
}