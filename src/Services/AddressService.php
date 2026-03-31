<?php

declare(strict_types=1);
namespace App\Services;

use App\Database;
use App\Models\Address;

class AddressService {


public function listAddress() {
  return Database::fetchAll("SELECT * FROM address", [],
        \PDO::FETCH_CLASS,
        Address::class);
}
    public function createAddress(
    $address,
    $address_number,
    $complemento,
    $district,
    $city,
    $state,
    $cep
    ) {
        Database::execute(
            "INSERT INTO address 
            (id, address, address_number, complemento, district, city, state, cep) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [2,$address,
                $address_number,
                $complemento,
                $district,
                $city,
                $state,
                $cep
            ]
        );
    }
}          
        