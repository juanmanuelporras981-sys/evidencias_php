<?php

declare(strict_types=1);

/**
 * Prueba de Conexión PDO, Lectura Puntual, Lectura Multirregistro (READ)
 * y Desinfección XSS (Guía 13).
 * Ejecutar desde la consola en la carpeta del proyecto:
 *     php tests/prueba_conexion.php
 */

require_once dirname(__DIR__) . '/views/helpers.php';
require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/Conexion.php';
require_once dirname(__DIR__) . '/models/UsuarioModel.php';

use App\Models\Conexion;
use App\Models\UsuarioModel;
use Config\Database;
use function Views\e;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

// 1. Conexion (clase base de los modelos)
$conexion = (new Conexion())->conectar();
if ($conexion instanceof PDO) {
    echo "OK: Conexion::conectar() retornó PDO" . PHP_EOL;

    try {
        $columnas = $conexion->query("SHOW COLUMNS FROM usuarios")->fetchAll(PDO::FETCH_COLUMN);
        echo "Columnas de la tabla usuarios: " . implode(', ', $columnas) . PHP_EOL;
    } catch (PDOException $e) {
        echo "ATENCIÓN: la tabla usuarios no existe. Ejecute database.sql." . PHP_EOL;
    }
}

// 2. Config\Database
try {
    $pdo = (new Database())->conectar();
    echo "OK: Config\\Database::conectar() retornó " . get_class($pdo) . PHP_EOL;
} catch (PDOException $e) {
    echo "FALLO: " . $e->getMessage() . PHP_EOL;
}

// 3. Lectura puntual + password_verify con el usuario de prueba
$usuarioModel = new UsuarioModel();
$usuario = $usuarioModel->obtenerPorEmail('demo@sena.edu.co');
if ($usuario === false) {
    echo "ATENCIÓN: no existe el usuario demo@sena.edu.co. Ejecute database.sql." . PHP_EOL;
} else {
    $valida = password_verify('PasswordDemo2026!', $usuario['password']);
    echo "OK: obtenerPorEmail() encontró a '{$usuario['usuario']}'. password_verify: "
        . ($valida ? 'correcta' : 'INCORRECTA') . PHP_EOL;
}

// 4. Lectura multirregistro (Guía 13 - Punto 6)
$todos = $usuarioModel->obtenerTodosUsuarios();
echo "OK: obtenerTodosUsuarios() retornó " . count($todos) . " registro(s)." . PHP_EOL;

// 5. Prueba de helper Views\e() contra XSS (Guía 13 - Punto 5 y 9)
$payloadXss = '<b onmouseover="alert(\'Prueba XSS\')">Usuario Prueba</b>';
echo "OK: Desinfección XSS -> " . e($payloadXss) . PHP_EOL;
