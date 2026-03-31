<?php

declare(strict_types=1);

namespace App\Models;

class Service
{
    public ?int $id;
    public ?int $id_employee;
    public ?string $description;
    public ?string $name_func;
    public ?float $value_un;
    public ?string $status;
}