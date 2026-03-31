<?php
declare(strict_types=1);

namespace App\Models;

class Billing
{
    public ?int $id;
    public ?int $id_appointment;
    public ?string $payment_method;
    public ?float $service_value;
    public ?float $amount_received;
    public ?float $change_value;
    public ?string $created_at;
}