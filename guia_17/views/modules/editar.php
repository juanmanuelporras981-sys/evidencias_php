<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use App\Middleware\SessionGuard;
use function Views\e;

// Vista privada: requiere sesión activa
SessionGuard::proteger();

// Si se envió el formulario POST, procesamos primero la actualización antes de consultar
UsuarioController::actualizarUsuario();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$usuario = UsuarioController::obtenerUsuarioPorId($id);

if (!$usuario) {
    echo '<section class="contenido-modulo"><div class="alerta alerta-error">Usuario no encontrado o inactivo.</div><a href="index.php?action=usuarios" class="btn btn-secundario">Volver al listado</a></section>';
    return;
}
?>

<section class="contenido-modulo">
    <h2>Actualizar Usuario</h2>
    <p>Modifique los datos del usuario seleccionado (Proceso UPDATE en dos fases).</p>

    <form method="POST">
        <input type="hidden" name="id" value="<?= e((string) $usuario['id']) ?>">

        <div>
            <label for="usuario">Nombre de Usuario</label>
            <input type="text" id="usuario" name="usuario" maxlength="50" value="<?= e((string) $usuario['usuario']) ?>" required>
        </div>

        <div>
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" maxlength="100" value="<?= e((string) $usuario['email']) ?>" required>
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
            <a href="index.php?action=usuarios" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
</section>
