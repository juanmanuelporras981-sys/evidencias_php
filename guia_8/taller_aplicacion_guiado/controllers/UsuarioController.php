<?php
declare(strict_types=1);

// controllers/UsuarioController.php
namespace Controllers;

use Models\UsuarioModel;
use PDOException;

class UsuarioController {
    private ?UsuarioModel $model = null;
    private ?string $errorConexion = null;

    public function __construct() {
        try {
            $this->model = new UsuarioModel();
        } catch (PDOException $e) {
            $this->errorConexion = $e->getMessage();
        }
    }

    public function mostrarFormulario(): void {
        $mensajeError = $this->errorConexion;
        require_once __DIR__ . '/../views/formulario_busqueda.php';
    }

    public function procesarSolicitud(): void {
        if ($this->model === null) {
            $mensajeError = $this->errorConexion ?? "Error de conexion con la base de datos.";
            require_once __DIR__ . '/../views/error.php';
            return;
        }

        $idRaw = $_POST['usuario_id'] ?? null;
        $idSanitizado = filter_var($idRaw, FILTER_VALIDATE_INT);

        if ($idSanitizado === false || $idSanitizado <= 0) {
            $mensajeError = "Peticion rechazada en el Controlador: ID de usuario invalido o no coherente.";
            require_once __DIR__ . '/../views/error.php';
            return;
        }

        try {
            $usuario = $this->model->obtenerPorId($idSanitizado);
            require_once __DIR__ . '/../views/resultado.php';
        } catch (PDOException $e) {
            $mensajeError = "Error al procesar la consulta en el servidor: " . $e->getMessage();
            require_once __DIR__ . '/../views/error.php';
        }
    }
}
