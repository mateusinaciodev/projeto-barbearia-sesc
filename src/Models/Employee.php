<?php

declare(strict_types=1);

namespace App\Models;

class Employee
{
    public ?int $id;
    public ?string $name;
    public ?string $specialty;
    public ?string $status;
    public ?float $value;
}