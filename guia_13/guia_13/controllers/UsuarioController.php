<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController
{
    /**
     * Procesa el registro de un nuevo usuario (movido desde FormularioController
     * para evitar el antipatrón Controlador Dios - Guía 13, Punto 1).
     */
    public static function registrarUsuario(): void
    {
        if (!isset($_POST['usuario'])) {
            return;
        }

        // 1. Desinfección inicial de las entradas con filter_input()
        $usuario  = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW));
        $email    = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $password = (string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

        // 2. Validación de campos requeridos y formato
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

        // 3. Empaquetado de datos y cifrado de la contraseña con password_hash()
        $datos = [
            'usuario'  => $usuario,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        // 4. Envío de los datos al Modelo
        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            // 5. Patrón PRG (Post/Redirect/Get): evita el reenvío del formulario con F5
            header('Location: index.php?action=ok');
            exit();
        } else {
            echo '<div class="alerta alerta-error">Error al registrar el usuario. Verifique que el usuario o el correo no estén registrados.</div>';
        }
    }

    /**
     * Obtiene el listado completo de usuarios registrados desde el Modelo
     * para transferirlo a la vista views/modules/usuarios.php (Guía 13, Punto 7).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listarUsuarios(): array
    {
        $modelo = new UsuarioModel();
        return $modelo->obtenerTodosUsuarios();
    }
}
