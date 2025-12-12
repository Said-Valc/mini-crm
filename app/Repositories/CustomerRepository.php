<?php

namespace App\Repositories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;

class CustomerRepository
{
    public function findOrCreateByPhone(string $phone, array $data): Customer
    {
        return Customer::firstOrCreate(
            ['phone' => $phone],
            $data
        );
    }
}