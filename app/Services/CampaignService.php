<?php

namespace App\Services;

use App\Models\Template;
use App\Repositories\Contracts\CampaignRepositoryInterface;
use App\Repositories\Contracts\TemplateRepositoryInterface;

class CampaignService
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected CampaignRepositoryInterface $repo, protected TemplateRepositoryInterface $templateRepo)
    {
    }

    public function all()
    {
        return $this->repo->all();
    }

    public function getTemplates()
    {
        return $this->templateRepo->all();
    }

    public function create(array $data)
    {
        $data['name'] = trim($data['name']);
        $data['status'] = empty($data['scheduled_at'])
            ? 'draft'
            : 'scheduled';
        $campaign = $this->repo->create($data);

        return $campaign;
    }

    public function find($id)
    {
        return $this->repo->find($id);
    }
}
