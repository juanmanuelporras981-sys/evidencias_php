<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Controllers\AuthController;
use App\Controllers\UsuarioController;

class FormularioController
{
    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = $_GET['action'] ?? 'index';
        if (!is_string($action)) {
            $action = 'no_valida';
        }

        // Acciones para hacer login o salir //
        if ($action === 'validarLogin') {
            $auth = new AuthController();
            $auth->login();
            return;
        }

        if ($action === 'salir' || $action === 'logout') {
            $auth = new AuthController();
            $auth->logout();
            return;
        }

        // Eliminar usuario con Borrado Lógico (Guía 14 - Punto 16)
        if ($action === 'borrar') {
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

            if ($id > 0) {
                UsuarioController::eliminarUsuario($id);
            }

            header('Location: index.php?action=usuarios&status=deleted');
            exit();
        }

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }
}
