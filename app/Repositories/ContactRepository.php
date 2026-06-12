<?php

namespace App\Repositories;

use App\Models\Contact;
use App\Repositories\Contracts\ContactRepositoryInterface;

class ContactRepository implements ContactRepositoryInterface
{
    public function all($perPage = 10)
    {
         return Contact::latest()->paginate($perPage);
    }

    public function insertMany(array $data){
         return Contact::insert($data);
    }
   
}
