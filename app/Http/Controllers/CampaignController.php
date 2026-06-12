<?php

namespace App\Http\Controllers;

use App\Jobs\SendCampaignJob;
use App\Models\Campaign;
use App\Services\CampaignService;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function __construct(protected CampaignService $campaignService)
    {
    }
    public function index()
    {
        $campaigns = $this->campaignService->all();
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $templates = $this->campaignService->getTemplates();

        return view('campaigns.create', compact('templates'));
    }

    public function store(Request $request)
    {
        $this->campaignService->create($request->all());

        return redirect()->route('campaigns.index');
    }

    public function show($id)
    {
        $campaign = $this->campaignService->find($id);

        return view('campaigns.show', compact('campaign'));
    }

    public function send($id)
    {
        $campaign = Campaign::findOrFail($id);
        if ($campaign->status === 'processing') {
            return back()->with('error', 'Already processing');
        }

        $campaign->update([
            'status' => 'processing'
        ]);

        SendCampaignJob::dispatch($campaign->id);

        return back()->with('success', 'Campaign queued for sending');
    }
}
