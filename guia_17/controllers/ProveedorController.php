<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProveedorModel;

class ProveedorController
{
    public static function registrarProveedorController(): void
    {
        if (!isset($_POST['nit'])) {
            return;
        }

        $datos = [
            'nit'          => trim((string) $_POST['nit']),
            'razon_social' => trim((string) $_POST['razon_social']),
            'telefono'     => trim((string) ($_POST['telefono'] ?? '')),
            'email'        => trim((string) ($_POST['email'] ?? '')),
        ];

        if ($datos['nit'] === '' || $datos['razon_social'] === '') {
            echo '<div class="alerta alerta-error">El NIT y la Razón Social son obligatorios.</div>';
            return;
        }

        $proveedorModel = new ProveedorModel();
        $respuesta = $proveedorModel->registrarProveedorModel($datos);

        if ($respuesta) {
            echo '<div class="alerta alerta-exito">Proveedor registrado correctamente.</div>';
        } else {
            echo '<div class="alerta alerta-error">Error al registrar proveedor.</div>';
        }
    }

    public static function listarProveedoresController(): array
    {
        $proveedorModel = new ProveedorModel();
        return $proveedorModel->obtenerTodosProveedoresModel();
    }

    public static function obtenerProveedorPorIdController(int $id): array | false
    {
        $proveedorModel = new ProveedorModel();
        return $proveedorModel->obtenerProveedorPorIdModel($id);
    }

    public static function actualizarProveedorController(): void
    {
        if (!isset($_POST['id'])) {
            return;
        }

        $id = (int) $_POST['id'];
        $datos = [
            'nit'          => trim((string) $_POST['nit']),
            'razon_social' => trim((string) $_POST['razon_social']),
            'telefono'     => trim((string) ($_POST['telefono'] ?? '')),
            'email'        => trim((string) ($_POST['email'] ?? '')),
        ];

        if ($id <= 0 || $datos['nit'] === '' || $datos['razon_social'] === '') {
            echo '<div class="alerta alerta-error">El NIT y la Razón Social son obligatorios.</div>';
            return;
        }

        $proveedorModel = new ProveedorModel();
        $respuesta = $proveedorModel->actualizarProveedorModel($id, $datos);

        if ($respuesta) {
            echo '<div class="alerta alerta-exito">Proveedor actualizado correctamente.</div>';
        } else {
            echo '<div class="alerta alerta-error">Error al actualizar proveedor.</div>';
        }
    }

    public static function eliminarProveedorController(int $id): bool
    {
        $proveedorModel = new ProveedorModel();
        return $proveedorModel->eliminarProveedorModel($id);
    }
}
