<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use App\Controllers\ProveedorController;
use function Views\e;

$productoController = new ProductoController();
$productoController->registrarProductoController();

$categorias = $productoController->obtenerCategoriasController();
$proveedores = ProveedorController::listarProveedoresController();
?>
<section class="contenido-modulo">
    <h2>Registrar Nuevo Producto</h2>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'ok'): ?>
        <div class="alerta alerta-exito">Producto registrado correctamente.</div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'error'): ?>
        <div class="alerta alerta-error">Ocurrió un error al registrar el producto. Verifique los datos y la categoría seleccionada.</div>
    <?php endif; ?>

    <form action="" method="POST">
        <div>
            <label for="categoria_id">Categoría:</label>
            <select name="categoria_id" id="categoria_id" required>
                <option value="">-- Seleccione una categoría --</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= e((string) $cat['id']) ?>">
                        <?= e((string) $cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="codigo">Código:</label>
            <input type="text" name="codigo" id="codigo" required>
        </div>

        <div>
            <label for="nombre">Nombre del Producto:</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>

        <div>
            <label for="precio">Precio ($):</label>
            <input type="number" step="0.01" name="precio" id="precio" required>
        </div>

        <div>
            <label for="stock">Stock Inicial:</label>
            <input type="number" name="stock" id="stock" required>
        </div>

        <fieldset>
            <legend>Asignar Proveedores (Relación N:M)</legend>
            <?php if (empty($proveedores)): ?>
                <p>No hay proveedores registrados o activos.</p>
            <?php else: ?>
                <?php foreach ($proveedores as $prov): ?>
                    <label>
                        <input type="checkbox" name="proveedores[]" value="<?= (int) $prov['id'] ?>">
                        <?= e((string) $prov['razon_social']) ?> (NIT: <?= e((string) $prov['nit']) ?>)
                    </label>
                <?php endforeach; ?>
            <?php endif; ?>
        </fieldset>

        <button type="submit" class="btn btn-primary">Guardar Producto</button>
    </form>
</section>
