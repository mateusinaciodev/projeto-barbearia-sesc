<?php

declare(strict_types=1);
namespace App\Services;


use App\Database;
use App\Models\Appointment;


class AppointmentService {

    public function appointmentsCompletedCurrentMonth() {

        $start = date('Y-m-01');
        $end   = date('Y-m-t');

        return Database::fetchAll(
            "SELECT s.description as service, COUNT(*) as total
            FROM appointment a
            JOIN service s ON s.id = a.id_service
            WHERE a.status = '2'
            AND a.day_appointment BETWEEN ? AND ?
            GROUP BY s.description
            ORDER BY total DESC",
            [$start, $end]
        );
    }

    public function countAppointmentsCurrentMonth() {
        return Database::fetchValue("SELECT COUNT(*) 
            FROM appointment 
            WHERE MONTH(day_appointment) = MONTH(CURDATE()) 
            AND YEAR(day_appointment) = YEAR(CURDATE())");
    }

    public function listAppointments() {
        return Database::fetchAll(
            "SELECT a.*, s.description AS service_description
            FROM appointment a
            JOIN service s ON s.id = a.id_service",
            [],
            \PDO::FETCH_CLASS,
            Appointment::class
        );
    }

    public function listAllAppointments() {
        return Database::fetchAll(
            "SELECT 
                a.id,
                a.time_appointment,
                a.value_service,
                c.name as customer_name,
                e.name as employee_name,
                s.description as service_name,
                CAST(a.status AS UNSIGNED) as status
            FROM appointment a
            JOIN customer c ON c.id = a.id_customer
            JOIN employee e ON e.id = a.id_employee
            JOIN service s ON s.id = a.id_service
            WHERE a.day_appointment = CURDATE()
            ORDER BY a.id DESC, a.time_appointment DESC"
        );
    }
    
    public function createAppointment(
        $id_customer, 
        $id_employee, 
        $id_service, 
        $time_appointment, 
        $value_service) {

        if (empty($id_customer)){
             throw new \InvalidArgumentException("Cliente não selecionado");
        }
        
         if (empty($id_employee)){
             throw new \InvalidArgumentException("Funcionário não selecionado");
        }

         if (empty($id_service)){
             throw new \InvalidArgumentException("Serviço não selecionado");
        }
       
        $day_appointment = date('Y-m-d');

        Database::execute(
            "INSERT INTO appointment 
            (id_customer, id_employee, id_service, day_appointment, time_appointment, value_service, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?)",
            [   $id_customer, 
                $id_employee, 
                $id_service, 
                $day_appointment, 
                $time_appointment, 
                $value_service,
                "1"
            ]
        );
    }

    public function finishAppointment($id)
    {
        Database::execute(
            "UPDATE appointment SET status = ? WHERE id = ?",
            ["2", $id]
        );

        return true;
    }

    public function deleteAppointment($id)
    {
        Database::execute(
            "UPDATE appointment SET status = ? WHERE id = ?",
            ["3", $id]
        );

        return true;
    }
}          
