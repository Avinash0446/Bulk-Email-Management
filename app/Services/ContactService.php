<?php

namespace App\Services;

use App\Repositories\Contracts\ContactRepositoryInterface;

class ContactService
{
    public function __construct(
        protected ContactRepositoryInterface $repo
    ) {
    }

    public function getAll($perPage = 10)
    {
        return $this->repo->all($perPage);
    }

}
