<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class Conexion
{
    private string $host = '127.0.0.1';
    private string $port = '3308';
    private string $dbName = 'cursophp_adso';
    private string $user = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    public function conectar(): ?PDO
    {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbName};charset={$this->charset}";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            return new PDO($dsn, $this->user, $this->password, $opciones);
        } catch (PDOException $e) {
            error_log('Error de conexion a la base de datos: ' . $e->getMessage());
            return null;
        }
    }
}
