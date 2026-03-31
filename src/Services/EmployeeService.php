<?php

declare(strict_types=1);
namespace App\Services;

use App\Database;
use App\Models\Employee;

class EmployeeService {


public function listEmployees() {
  return Database::fetchAll("SELECT id, name FROM employee WHERE status = 1 ORDER BY name", [],
        \PDO::FETCH_CLASS,
        Employee::class);
}
    public function createEmployee(
        $name,
        $specialty,
        $value
        ) {
        if (empty($name)){
             throw new \InvalidArgumentException("O nome é obrigatório");
        }

        Database::execute(
            "INSERT INTO employee 
            (name, specialty, status, value) 
            VALUES (?, ?, ?, ?)",
            [$name,
            $specialty,
            "1",
            $value
            ]
        );
    }
}          
        