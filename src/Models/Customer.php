<?php
declare(strict_types=1);

namespace App\Models;

class Customer
{
    public ?int $id;
    public ?int $id_address;
    public ?string $name;
    public ?string $phone;
    public ?string $date_nasc;
    public ?string $nickname;
    public ?string $status;
}