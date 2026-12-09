<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController
{
    /**
     * Procesa el registro de un nuevo usuario.
     */
    public static function registrarUsuario(): void
    {
        if (!isset($_POST['usuario'])) {
            return;
        }

        $usuario  = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW));
        $email    = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $password = (string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

        if ($usuario === '' || $email === '' || $password === '') {
            echo '<div class="alerta alerta-error">Todos los campos son obligatorios.</div>';
            return;
        }

        if (mb_strlen($usuario) > 50) {
            echo '<div class="alerta alerta-error">El usuario no puede tener más de 50 caracteres.</div>';
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
            echo '<div class="alerta alerta-error">El correo electrónico no es válido.</div>';
            return;
        }

        $datos = [
            'usuario'  => $usuario,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            header('Location: index.php?action=ok');
            exit();
        } else {
            echo '<div class="alerta alerta-error">Error al registrar el usuario. Verifique que el usuario o el correo no estén registrados.</div>';
        }
    }

    /**
     * Obtiene el listado de todos los usuarios activos.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listarUsuarios(): array
    {
        $modelo = new UsuarioModel();
        return $modelo->obtenerTodosUsuarios();
    }

    /**
     * Obtiene un usuario activo por su ID para la precarga de edición (Guía 14, Punto 9).
     */
    public static function obtenerUsuarioPorId(int $id): array | false
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->obtenerUsuarioPorId($id);
    }

    /**
     * Procesa la actualización de un usuario vía POST (Guía 14, Punto 10).
     */
    public static function actualizarUsuario(): void
    {
        if (!isset($_POST['id'])) {
            return;
        }

        $id      = (int) $_POST['id'];
        $usuario = trim((string) ($_POST['usuario'] ?? ''));
        $email   = trim((string) ($_POST['email'] ?? ''));

        if ($id <= 0 || $usuario === '' || $email === '') {
            echo '<div class="alerta alerta-error">Todos los campos son obligatorios para actualizar.</div>';
            return;
        }

        if (mb_strlen($usuario) > 50) {
            echo '<div class="alerta alerta-error">El nombre de usuario no puede superar los 50 caracteres.</div>';
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
            echo '<div class="alerta alerta-error">El correo electrónico ingresado no es válido.</div>';
            return;
        }

        $datos = [
            'usuario' => $usuario,
            'email'   => $email,
        ];

        $usuarioModel = new UsuarioModel();
        $respuesta = $usuarioModel->actualizarUsuario($id, $datos);

        if ($respuesta) {
            header('Location: index.php?action=usuarios&status=updated');
            exit();
        } else {
            echo '<div class="alerta alerta-error">Error al actualizar el usuario. Verifique que el usuario o correo no estén en uso.</div>';
        }
    }

    /**
     * Ejecuta el borrado lógico (Soft Delete) de un usuario por ID (Guía 14, Punto 11).
     */
    public static function eliminarUsuario(int $id): bool
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->eliminarUsuario($id);
    }
}
