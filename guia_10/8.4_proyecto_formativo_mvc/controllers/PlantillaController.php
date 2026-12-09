<?php

declare(strict_types=1);

namespace App\Controllers;

class PlantillaController
{
    public function cargarPlantilla(): void
    {
        include \dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'template.php';
    }
}
