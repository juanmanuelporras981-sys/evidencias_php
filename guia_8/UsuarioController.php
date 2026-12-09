<?php
declare(strict_types=1);

// Ejercicio 1: Implementacion del Controlador Base y Validacion del Lado del Servidor
namespace App\Controllers;

use App\Models\UsuarioModel;
use PDOException;

class UsuarioController {
    private UsuarioModel $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function procesarSolicitud(): void {
        $idRaw = $_POST['usuario_id'] ?? null;
        $idSanitizado = filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idSanitizado === false || $idSanitizado <= 0) {
            $mensajeError = "Peticion rechazada en el Controlador: ID de usuario invalido o no coherente.";
            $vistaError = __DIR__ . '/taller_aplicacion_guiado/views/error.php';
            if (file_exists($vistaError)) {
                require_once $vistaError;
            } else {
                echo "<p style='color:red;'>" . htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') . "</p>";
            }
            return;
        }

        try {
            $usuario = $this->model->obtenerPorId($idSanitizado);
            $vistaResultado = __DIR__ . '/taller_aplicacion_guiado/views/resultado.php';
            if (file_exists($vistaResultado)) {
                require_once $vistaResultado;
            } else {
                print_r($usuario);
            }
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Error en el modelo: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
        }
    }
}

// Si se abre este archivo directamente en el navegador (localhost/.../UsuarioController.php), muestra estado en lugar de pantalla en blanco
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    echo "<h3>Ejercicio 1: UsuarioController.php cargado correctamente (PHP " . PHP_VERSION . ")</h3>";
    echo "<p>Este archivo contiene la clase <strong>App\\Controllers\\UsuarioController</strong> con validacion <code>filter_var(..., FILTER_VALIDATE_INT)</code>.</p>";
    echo "<p>Para probar el flujo web completo con formulario y base de datos, abre: <a href='taller_aplicacion_guiado/public/index.php'>taller_aplicacion_guiado/public/index.php</a></p>";
}
