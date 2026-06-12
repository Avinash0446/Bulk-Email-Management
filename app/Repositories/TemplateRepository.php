<?php

namespace App\Repositories;

use App\Models\Template;
use App\Repositories\Contracts\TemplateRepositoryInterface;

class TemplateRepository implements TemplateRepositoryInterface
{
    public function all()
    {
        return Template::latest()->get();
    }

    public function find($id)
    {
        return Template::findOrFail($id);
    }

    public function create(array $data)
    {
        return Template::create($data);
    }

    public function update($id, array $data)
    {
        $Template = Template::findOrFail($id);
        $Template->update($data);
        return $Template;
    }

}
