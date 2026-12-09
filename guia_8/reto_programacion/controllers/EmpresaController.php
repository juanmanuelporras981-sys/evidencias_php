<?php
declare(strict_types=1);

// controllers/EmpresaController.php
namespace Controllers;

use Models\EmpresaModel;
use PDOException;

class EmpresaController {
    private ?EmpresaModel $model = null;
    private ?string $errorConexion = null;

    public function __construct() {
        try {
            $this->model = new EmpresaModel();
        } catch (PDOException $e) {
            $this->errorConexion = $e->getMessage();
        }
    }

    public function mostrarRegistro(?string $mensajeExito = null, ?string $mensajeError = null): void {
        $empresas = [];
        if ($this->model === null) {
            $mensajeError = $mensajeError ?? $this->errorConexion;
        } else {
            try {
                $empresas = $this->model->listarEmpresas();
            } catch (PDOException $e) {
                $mensajeError = $mensajeError ?? $e->getMessage();
            }
        }
        require_once __DIR__ . '/../views/registro_empresa.php';
    }

    public function guardarEmpresa(): void {
        if ($this->model === null) {
            $this->mostrarRegistro(null, $this->errorConexion ?? "Error de conexion a MySQL.");
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->mostrarRegistro(null, "Metodo HTTP no permitido.");
            return;
        }

        $nitRaw = trim((string)($_POST['nit'] ?? ''));
        $razonRaw = trim((string)($_POST['razon_social'] ?? ''));
        $sectorRaw = trim((string)($_POST['sector_economico'] ?? ''));
        $correoRaw = trim((string)($_POST['correo'] ?? ''));
        $telefonoRaw = trim((string)($_POST['telefono'] ?? ''));
        $direccionRaw = trim((string)($_POST['direccion'] ?? ''));

        $nit = filter_var($nitRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $razonSocial = filter_var($razonRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $sector = filter_var($sectorRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $correo = filter_var($correoRaw, FILTER_VALIDATE_EMAIL);
        $telefono = filter_var($telefonoRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $direccion = filter_var($direccionRaw, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $errores = [];

        if ($nit === false || !preg_match('/^[0-9]{6,12}(-[0-9])?$/', $nit)) {
            $errores[] = "El NIT debe tener entre 6 y 12 digitos (opcional digito de verificacion ej. 900123456-1).";
        }
        if ($razonSocial === false || mb_strlen($razonSocial) < 3) {
            $errores[] = "La razon social es obligatoria y debe tener al menos 3 caracteres.";
        }
        if ($sector === false || $sector === '') {
            $errores[] = "Debe seleccionar un sector economico valido.";
        }
        if ($correo === false) {
            $errores[] = "El correo electronico corporativo no tiene un formato valido.";
        }
        if ($telefono === false || !preg_match('/^[0-9]{7,10}$/', $telefono)) {
            $errores[] = "El telefono debe contener entre 7 y 10 digitos numericos.";
        }
        if ($direccion === false || mb_strlen($direccion) < 5) {
            $errores[] = "La direccion en Girardot debe tener al menos 5 caracteres.";
        }

        if (!empty($errores)) {
            $mensajeError = "Validacion Servidor Rechazada: " . implode(" ", $errores);
            $this->mostrarRegistro(null, $mensajeError);
            return;
        }

        try {
            $this->model->registrarEmpresa(
                (string)$nit,
                (string)$razonSocial,
                (string)$sector,
                (string)$correo,
                (string)$telefono,
                (string)$direccion
            );
            $this->mostrarRegistro("Empresa cliente de Girardot registrada exitosamente en el sistema.", null);
        } catch (PDOException $e) {
            $this->mostrarRegistro(null, $e->getMessage());
        }
    }
}
