<?php

declare(strict_types=1);

require_once __DIR__ . '/models/Conexion.php';
require_once __DIR__ . '/models/Enlaces.php';
require_once __DIR__ . '/controllers/PerfilController.php';
require_once __DIR__ . '/controllers/FormularioController.php';

use App\Controllers\FormularioController;

$plantilla = new FormularioController();
$plantilla->cargarPlantilla();
