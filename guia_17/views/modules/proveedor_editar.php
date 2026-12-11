<?php

declare(strict_types=1);

use App\Controllers\ProveedorController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

ProveedorController::actualizarProveedorController();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$proveedor = ProveedorController::obtenerProveedorPorIdController($id);

if (!$proveedor) {
    echo '<section class="contenido-modulo"><div class="alerta alerta-error">Proveedor no encontrado.</div><a href="index.php?action=proveedor_listado" class="btn btn-secundario">Volver al listado</a></section>';
    return;
}
?>
<section class="contenido-modulo">
    <h2>Actualizar Proveedor</h2>
    <p>Modifique los datos del proveedor seleccionado.</p>

    <form method="POST">
        <input type="hidden" name="id" value="<?= e((string) $proveedor['id']) ?>">

        <div>
            <label for="nit">NIT:</label>
            <input type="text" id="nit" name="nit" value="<?= e((string) $proveedor['nit']) ?>" required>
        </div>

        <div>
            <label for="razon_social">Razón Social:</label>
            <input type="text" id="razon_social" name="razon_social" value="<?= e((string) $proveedor['razon_social']) ?>" required>
        </div>

        <div>
            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono" value="<?= e((string) ($proveedor['telefono'] ?? '')) ?>">
        </div>

        <div>
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" value="<?= e((string) ($proveedor['email'] ?? '')) ?>">
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Actualizar Proveedor</button>
            <a href="index.php?action=proveedor_listado" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
</section>
