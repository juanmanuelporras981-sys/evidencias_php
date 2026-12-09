<?php

declare(strict_types=1);

ob_start();

// Los errores se registran en logs/app.log y no se muestran al usuario
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/logs/app.log');

// Importar helper.php 
require_once 'views/helpers.php';

// Importar la configuración y los modelos //
require_once 'config/Database.php';
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'models/UsuarioModel.php';

require_once 'middleware/SessionGuard.php';

require_once 'controllers/FormularioController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/PaginasController.php';
require_once 'controllers/UsuarioController.php';


\App\Middleware\SessionGuard::iniciarSesion();

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
