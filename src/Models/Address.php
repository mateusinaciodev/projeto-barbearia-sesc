<?php
declare(strict_types=1);

namespace App\Models;

class Address
{
    public ?int $id;
    public ?string $address;
    public ?string $address_umber;
    public ?string $complemento;
    public ?string $district;
    public ?string $city;
    public ?string $state;
    public ?string $cep;
}
