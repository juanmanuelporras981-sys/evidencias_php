<?php

declare(strict_types=1);

namespace App\Controllers;

class RouterController
{
    /**
     * Interpreta acciones especiales y delega al controlador correspondiente
     * (Principio de Responsabilidad unica
     */
    public static function dispatch(): void
    {
        $action = $_GET['action'] ?? '';
        if (!is_string($action)) {
            return;
        }

        switch ($action) {
            case 'validarLogin':
                (new AuthController())->login();
                break;

            case 'salir':
            case 'logout':
                (new AuthController())->logout();
                break;

            case 'borrar':
                if (isset($_GET['id'])) {
                    UsuarioController::eliminarUsuario((int) $_GET['id']);
                }
                header('Location: index.php?action=usuarios&status=deleted');
                exit();
        }
    }
}
