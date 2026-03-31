<?php
declare(strict_types=1);

namespace App\Services;

use App\Database;
use App\Models\Billing;

class BillingService
{
    /**
     * Criar faturamento
     */
    public function create(
        int $idAppointment,
        string $paymentMethod,
        float $serviceValue,
        float $amountReceived,
        float $changeValue
    ): void {

        if (
            empty($idAppointment) ||
            empty($paymentMethod)
        ) {
            throw new \InvalidArgumentException("Dados de faturamento inválidos");
        }

        // 🔒 regra de negócio: não pode pagar menos
        if ($amountReceived < $serviceValue) {
            throw new \InvalidArgumentException("Valor recebido menor que o valor do serviço");
        }

        Database::execute(
            "INSERT INTO billing 
            (id_appointment, payment_method, value, amount_received, change_value) 
            VALUES (?, ?, ?, ?, ?)",
            [
                $idAppointment,
                $paymentMethod,
                $serviceValue,
                $amountReceived,
                $changeValue
            ]
        );
    }

    /**
     * Total faturado no mês
     */
    public function totalBillingCurrentMonth(): float
    {
        return (float) Database::fetchValue(
            "SELECT COALESCE(SUM(value), 0) 
            FROM billing 
            WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
            AND YEAR(created_at) = YEAR(CURRENT_DATE())"
        );
    }

    /**
     * Total faturado no dia
     */
    public function totalBillingToday(): float
    {
        return (float) Database::fetchValue(
            "SELECT COALESCE(SUM(service_value), 0) 
            FROM billing 
            WHERE DATE(created_at) = CURRENT_DATE()"
        );
    }

    /**
     * Listar faturamentos
     */
    public function listBilling(): array
    {
        return Database::fetchAll(
            "SELECT * FROM billing ORDER BY created_at DESC",
            [],
            \PDO::FETCH_CLASS,
            Billing::class
        );
    }

    /**
     * Buscar faturamento por atendimento
     */
    public function getByAppointment($idAppointment): ?Billing
    {        
        $result = Database::fetchAll(
            "SELECT * FROM billing WHERE id_appointment = ? LIMIT 1",
            [$idAppointment],
            \PDO::FETCH_CLASS,
            Billing::class
        );

        return $result[0] ?? null;        
    }
}