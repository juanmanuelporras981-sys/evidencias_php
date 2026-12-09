# Guía 15 – Ajuste del Proyecto con la Arquitectura MVC con PHP 8.x

Programa ADSO (228118) – SENA. Continúa el proyecto de las guías 10 a 14 aplicando refactorización y Principio de Responsabilidad Única (SRP).

## Cambios implementados (Guía 15)

1. **`controllers/RouterController.php` (Nuevo):** Centraliza el despacho de acciones especiales (`validarLogin`, `salir`/`logout`, `borrar`) mediante `RouterController::dispatch()` y delega a `AuthController` o `UsuarioController`.
2. **`index.php` (Actualizado):** Importa `controllers/RouterController.php` y ejecuta `\App\Controllers\RouterController::dispatch()` antes de cargar la plantilla.
3. **`controllers/FormularioController.php` (Refactorizado/Limpio):** Deja de interpretar `validarLogin`, `salir` y `borrar`, conservando únicamente `cargarPlantilla()` y `traerPaginaController()` para resolver vistas.
4. **Diagramas UML (`docs/uml/`):**
   - `diagrama_arquitectura_refactorizada.puml` (Gráfica 7)
   - `diagrama_flujo_solicitud.puml` (Gráfica 9)
   - `diagrama_secuencia_soft_delete.puml` (Gráfica 10)
   - `diagrama_clases_refactorizado.puml` (Gráfica 11)

## Verificación en XAMPP

1. Copie la carpeta `guia_15` dentro de `htdocs` (manteniendo MySQL activo en puerto `3308` y la base `cursophp_adso` con la columna `activo`).
2. Abra `http://localhost/guia_15/index.php?action=login` y pruebe inicio de sesión, listado, edición, borrado lógico y cierre de sesión.
