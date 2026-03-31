<?php

declare(strict_types=1);

namespace App\Models;

class Appointment
{
    public ?int $id;
    public ?int $id_customer;
    public ?int $id_employee;
    public ?int $id_service;
    public ?string $date_appointment;
    public ?string $time_appointment;
    public ?float $value_service;
    public ?string $status;
    public ?string $service_description;
}
