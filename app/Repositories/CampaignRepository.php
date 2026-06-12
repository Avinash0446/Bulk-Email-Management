<?php

namespace App\Repositories;

use App\Models\Campaign;
use App\Repositories\Contracts\CampaignRepositoryInterface;

class CampaignRepository implements CampaignRepositoryInterface
{
    public function all()
    {
        return Campaign::latest()->get();
    }

    public function find($id)
    {
         return Campaign::with('template')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Campaign::create($data);
    }

    public function update($id, array $data)
    {
        $Campaign = Campaign::findOrFail($id);
        $Campaign->update($data);
        return $Campaign;
    }

    public function delete($id)
    {
        return Campaign::destroy($id);
    }
}
