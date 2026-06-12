<?php

namespace App\Repositories\Contracts;

interface ContactRepositoryInterface
{
    public function all();
    public function insertMany(array $data);
}
