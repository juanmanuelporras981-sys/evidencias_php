<?php

declare(strict_types=1);

use App\Controllers\PaginasController;
use function Views\e;

$sesionActiva = !empty($_SESSION['is_logged']) && $_SESSION['is_logged'] === true;

$claseActiva = static function (string $pagina): string {
    if (class_exists(PaginasController::class)) {
        return PaginasController::claseActiva($pagina);
    }
    $actual = $_GET['action'] ?? 'registro';
    return ($actual === $pagina) ? 'activo' : '';
};
?>
<nav class="navegacion-principal">
    <ul>
        <li class="nav-item">
            <a class="nav-link <?= $claseActiva('inicio') ?>" href="index.php?action=inicio">Inicio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $claseActiva('registro') ?>" href="index.php?action=registro">Registro</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $claseActiva('usuarios') ?>" href="index.php?action=usuarios">Usuarios</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $claseActiva('contacto') ?>" href="index.php?action=contacto">Contacto</a>
        </li>

        <?php if ($sesionActiva): ?>
            <li class="nav-item">
                <a class="nav-link <?= $claseActiva('dashboard') ?>" href="index.php?action=dashboard">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $claseActiva('perfil') ?>" href="index.php?action=perfil">Perfil</a>
            </li>
            <li class="nav-item nav-derecha">
                <a href="index.php?action=salir" class="btn btn-danger">Cerrar sesión</a>
            </li>
        <?php else: ?>
            <li class="nav-item nav-derecha">
                <a class="nav-link <?= $claseActiva('login') ?>" href="index.php?action=login">Login</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
