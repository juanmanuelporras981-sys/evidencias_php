<?php
declare(strict_types=1);

// public/index.php - Front Controller
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';

use Controllers\UsuarioController;

$controller = new UsuarioController();
$action = $_GET['action'] ?? 'index';

if ($action === 'buscar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->procesarSolicitud();
} else {
    $controller->mostrarFormulario();
}
