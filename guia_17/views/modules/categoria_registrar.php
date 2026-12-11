<?php

declare(strict_types=1);

use App\Controllers\CategoriaController;
use function Views\e;

$categoriaController = new CategoriaController();
$categoriaController->registrarCategoriaController();
?>
<section class="contenido-modulo">
    <h2>Registrar Nueva Categoría</h2>
    <form action="" method="POST">
        <div>
            <label for="nombre">Nombre de la Categoría:</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>
        <div>
            <label for="descripcion">Descripción de la Categoría:</label>
            <input type="text" name="descripcion" id="descripcion">
        </div>
        <button type="submit" class="btn btn-primary">Guardar Categoría</button>
    </form>
</section>
