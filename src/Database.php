<?php

declare(strict_types=1);

namespace App;

use PDO;

// Classe Database - Responsável por gerenciar a conexão com o banco de dados
class Database {
    
    // Método estático para obter uma conexão com o banco de dados
    // Retorna um objeto PDO configurado para MySQL
    private static function getConnection() {
        // Cria e retorna uma nova instância de PDO (PHP Data Object)
        return new PDO(
            "mysql:host=localhost;dbname=pip_barber;charset=utf8",  // String de conexão: driver, host, nome do banco e charset
            "root",  // Nome de usuário do banco de dados
            "",  // Senha do banco de dados (vazia neste caso)
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION  // Configuração para lançar exceções em caso de erros
            ]
        );
    }

    // Método estático para executar uma query SELECT e retornar todos os resultados
    // Parâmetros: $query (string SQL) e $params (array de parâmetros opcionais para a query)
    public static function fetchAll($query, $params = [], $fetchMode = PDO::FETCH_ASSOC, $className = null) {
        $conn = self::getConnection();  // Obtém a conexão com o banco de dados
        $stmt = $conn->prepare($query);  // Prepara a query SQL para execução segura
        $stmt->execute($params);  // Executa a query com os parâmetros fornecidos
        if ($fetchMode === PDO::FETCH_CLASS && $className) {
            return $stmt->fetchAll(PDO::FETCH_CLASS, $className);
        }

        return $stmt->fetchAll($fetchMode);
    }

    public static function fetch($query, $params = [], $fetchMode = PDO::FETCH_ASSOC, $className = null) {
        $conn = self::getConnection();
        $stmt = $conn->prepare($query);
        $stmt->execute($params);

        if ($fetchMode === PDO::FETCH_CLASS && $className) {
            $stmt->setFetchMode(PDO::FETCH_CLASS, $className);
            return $stmt->fetch();
        }

        return $stmt->fetch($fetchMode);
    }   

    public static function fetchValue($query, $params = []) {
        $conn = self::getConnection();
        $stmt = $conn->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchColumn();
    }

    // Método estático para executar uma query (INSERT, UPDATE, DELETE)
    // Parâmetros: $query (string SQL) e $params (array de parâmetros opcionais para a query)
    public static function execute($query, $params = []) {
        $conn = self::getConnection();  // Obtém a conexão com o banco de dados
        $stmt = $conn->prepare($query);  // Prepara a query SQL para execução segura
        $stmt->execute($params);  // Executa a query com os parâmetros fornecidos
    }
}
