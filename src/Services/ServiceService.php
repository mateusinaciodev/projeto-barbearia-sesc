<?php


declare(strict_types=1);
namespace App\Services;

use App\Database;
use App\Models\Service;

class ServiceService {

    public function listServices() {
        return Database::fetchAll("SELECT id, description, value_un FROM service WHERE status = 1 ORDER BY id", [],
            \PDO::FETCH_CLASS,
            Service::class);
    }

    public function createService (
        $id_employee,
        $description,
        $name_func,
        $value_un
    ) {
        if (empty($id_employee)){
             throw new \InvalidArgumentException("O funcionário é obrigatório");
        }

        Database::execute(
            "INSERT INTO service 
            (id_employee, description, name_func, value_un, status) 
            VALUES (?, ?, ?, ?, ?)",
            [$id_employee,
            $description,
            $name_func,
            $value_un,
            "1"
            ]
        );
    }
}          
