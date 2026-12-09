<?php

declare(strict_types=1);

// 1. Interfaz LoggerInterface
interface LoggerInterface
{
    public function log(string $mensaje): void;
}

// 2. Clase FileLogger (escribe en archivo)
class FileLogger implements LoggerInterface
{
    public function __construct(
        private string $archivo = 'app.log'
    ) {}

    public function log(string $mensaje): void
    {
        $linea = "[" . date('Y-m-d H:i:s') . "] [FILE] " . $mensaje . PHP_EOL;
        file_put_contents($this->archivo, $linea, FILE_APPEND);
    }
}

// 3. Clase ConsoleLogger (imprime en pantalla)
class ConsoleLogger implements LoggerInterface
{
    public function log(string $mensaje): void
    {
        echo "[" . date('Y-m-d H:i:s') . "] [CONSOLE] " . $mensaje . "\n";
    }
}

// 4. Clase DatabaseLogger (simula insercion en base de datos)
class DatabaseLogger implements LoggerInterface
{
    public function log(string $mensaje): void
    {
        echo "[" . date('Y-m-d H:i:s') . "] [DATABASE] INSERT INTO logs (mensaje) VALUES ('" . addslashes($mensaje) . "');\n";
    }
}


function registrarEvento(array $loggers, string $mensaje): void
{
    foreach ($loggers as $logger) {
        if ($logger instanceof LoggerInterface) {
            $logger->log($mensaje);
        }
    }
}

$loggers = [
    new FileLogger(__DIR__ . '/logs_sistema.txt'),
    new ConsoleLogger(),
    new DatabaseLogger(),
];

registrarEvento($loggers, "Usuario inició sesión en el sistema.");