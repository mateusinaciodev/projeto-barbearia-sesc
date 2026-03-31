<?php
declare(strict_types=1);
namespace App\Services;

use App\Database;
use App\Models\Customer;

class CustomerService {

    public function countCustomers() {
        return Database::fetchValue("SELECT COUNT(*) FROM customer");
    }


    public function listCustomers() {
        return Database::fetchAll("SELECT id, name FROM customer WHERE status = 1  ORDER BY name", [],
            \PDO::FETCH_CLASS,
            Customer::class);
    }
    
    public function createCustomer(
        $idAddress, 
        $name, 
        $phone, 
        $dateNasc, 
        $nickname
        ) {
        if (empty($idAddress) or empty($name) or empty($nickname)){
             throw new \InvalidArgumentException("Endereço, Nome e nickname são obrigatórios");
        }

        Database::execute(
            "INSERT INTO customer 
            (id, id_address, name, phone, date_nasc, nickname, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?)",
            [1,$idAddress, 
            $name, 
            $phone, 
            $dateNasc, 
            $nickname,
             "1"
            ]
        );
    }
}          
        