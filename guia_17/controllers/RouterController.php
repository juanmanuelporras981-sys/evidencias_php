<?php

declare(strict_types=1);

namespace App\Controllers;

class RouterController
{
    /**
     * Interpreta acciones especiales y delega al controlador correspondiente
     * (Principio de Responsabilidad Única - Guía 15, 16 y 17).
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

            case 'proveedor_borrar':
                if (isset($_GET['id'])) {
                    ProveedorController::eliminarProveedorController((int) $_GET['id']);
                    header('Location: index.php?action=proveedor_listado&status=deleted');
                    exit();
                }
                break;

            case 'producto_borrar':
                if (isset($_GET['id'])) {
                    $productoController = new ProductoController();
                    $productoController->eliminarProductoController((int) $_GET['id']);
                    header('Location: index.php?action=productos_listado&msg=deleted');
                    exit();
                }
                break;
        }
    }
}
