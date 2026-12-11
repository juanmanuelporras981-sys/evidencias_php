<?php

declare(strict_types=1);

use App\Controllers\ProveedorController;

?>
<section class="contenido-modulo">
    <h2>Registro de Proveedores</h2>
    <p>Ingrese los datos del proveedor para vincularlo posteriormente a los productos.</p>

    <?php ProveedorController::registrarProveedorController(); ?>

    <form method="POST">
        <div>
            <label for="nit">NIT:</label>
            <input type="text" id="nit" name="nit" required>
        </div>

        <div>
            <label for="razon_social">Razón Social:</label>
            <input type="text" id="razon_social" name="razon_social" required>
        </div>

        <div>
            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono">
        </div>

        <div>
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email">
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Guardar Proveedor</button>
            <a href="index.php?action=proveedor_listado" class="btn btn-secundario">Ver Listado</a>
        </div>
    </form>
</section>
