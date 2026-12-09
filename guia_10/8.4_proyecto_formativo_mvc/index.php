<?php

declare(strict_types=1);

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Conexion.php';
require_once __DIR__ . '/models/Enlaces.php';
require_once __DIR__ . '/controllers/PaginasController.php';
require_once __DIR__ . '/controllers/PlantillaController.php';

use App\Controllers\PlantillaController;

$app = new PlantillaController();
$app->cargarPlantilla();
