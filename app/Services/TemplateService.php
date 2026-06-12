<?php

namespace App\Services;

use App\Repositories\Contracts\TemplateRepositoryInterface;

class TemplateService
{
    public function __construct(
        protected TemplateRepositoryInterface $repo
    ) {
    }

    public function all()
    {
        return $this->repo->all();
    }

    public function createTemplate(array $data)
    {
        $data['name'] = trim($data['name']);
        $data['subject'] = trim($data['subject']);
        $data['body'] = $this->sanitizeBody($data['body']);

        return $this->repo->create($data);
    }

    private function sanitizeBody(string $body): string
    {
        return htmlspecialchars($body, ENT_QUOTES, 'UTF-8');
    }

    public function find($id)
    {
        return $this->repo->find($id);
    }

    public function update($id, array $data)
    {
        $data['name'] = trim($data['name']);
        $data['subject'] = trim($data['subject']);
        $data['body'] = $this->sanitizeBody($data['body']);

        return $this->repo->update($id, $data);
    }
}
