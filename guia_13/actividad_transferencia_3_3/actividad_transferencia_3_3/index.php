<?php

declare(strict_types=1);

ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/logs/app.log');

// Helper de desinfección XSS
require_once 'views/helpers.php';

// Modelos
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/ProductoModel.php';

// Controladores
require_once 'controllers/FormularioController.php';
require_once 'controllers/ProductoController.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
