<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use App\Controllers\ProveedorController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

$productoController = new ProductoController();
$productoController->actualizarProductoController();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    echo '<section class="contenido-modulo"><div class="alerta alerta-error">Producto no válido.</div></section>';
    return;
}

$producto = $productoController->obtenerProductoPorIdController($id);

if (!$producto) {
    echo '<section class="contenido-modulo"><div class="alerta alerta-error">Producto no encontrado.</div></section>';
    return;
}

$categorias = $productoController->obtenerCategoriasController();
$proveedores = ProveedorController::listarProveedoresController();
$proveedoresAsignados = $productoController->obtenerProveedoresAsignadosController($id);
?>
<section class="contenido-modulo">
    <h2>Actualizar Producto</h2>
    <p>Edite los datos básicos y sincronice los proveedores asociados en la tabla pivote.</p>

    <form method="POST">
        <input type="hidden" name="id" value="<?= e((string) $producto['id']) ?>">

        <div>
            <label for="categoria_id">Categoría:</label>
            <select name="categoria_id" id="categoria_id" required>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= e((string) $cat['id']) ?>" <?= ((int) $cat['id'] === (int) $producto['categoria_id']) ? 'selected' : '' ?>>
                        <?= e((string) $cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="codigo">Código:</label>
            <input type="text" id="codigo" name="codigo" value="<?= e((string) $producto['codigo']) ?>" required>
        </div>

        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?= e((string) $producto['nombre']) ?>" required>
        </div>

        <div>
            <label for="precio">Precio ($):</label>
            <input type="number" step="0.01" id="precio" name="precio" value="<?= e((string) $producto['precio']) ?>" required>
        </div>

        <div>
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" value="<?= e((string) $producto['stock']) ?>" required>
        </div>

        <fieldset>
            <legend>Proveedores Asociados</legend>
            <?php if (empty($proveedores)): ?>
                <p>No hay proveedores registrados o activos.</p>
            <?php else: ?>
                <?php foreach ($proveedores as $proveedor): ?>
                    <label>
                        <input type="checkbox" name="proveedores[]" value="<?= (int) $proveedor['id'] ?>"
                            <?= in_array((int) $proveedor['id'], array_map('intval', $proveedoresAsignados), true) ? 'checked' : '' ?>>
                        <?= e((string) $proveedor['razon_social']) ?> (<?= e((string) $proveedor['nit']) ?>)
                    </label>
                <?php endforeach; ?>
            <?php endif; ?>
        </fieldset>

        <div>
            <button type="submit" class="btn btn-primary">Actualizar Producto</button>
            <a href="index.php?action=productos_listado" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
</section>
