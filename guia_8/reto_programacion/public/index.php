<?php
declare(strict_types=1);

// public/index.php - Front Controller
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/EmpresaModel.php';
require_once __DIR__ . '/../controllers/EmpresaController.php';

use Controllers\EmpresaController;

$controller = new EmpresaController();
$action = $_GET['action'] ?? 'index';

if ($action === 'guardar') {
    $controller->guardarEmpresa();
} else {
    $controller->mostrarRegistro();
}
