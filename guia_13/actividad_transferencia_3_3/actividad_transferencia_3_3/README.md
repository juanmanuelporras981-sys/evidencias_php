# Guía 13 – Sección 3.3: Actividades de Transferencia del Conocimiento

**Reto Práctico:** Implementación del Módulo de Consulta Multirregistro (`Listado de Productos`) en arquitectura MVC con PHP 8.x.

## Cumplimiento de Requisitos Técnicos Obligatorios (Sección 3.3)

1. **Método en el Modelo (`models/ProductoModel.php`):**
   - Implementa `obtenerTodos(): array` utilizando sentencias preparadas (`$pdo->prepare($sql)`), `execute()` y `fetchAll(PDO::FETCH_ASSOC)`.
2. **Método en el Controlador (`controllers/ProductoController.php`):**
   - Implementa `listarProductos(): array`, capturando el arreglo multidimensional retornado por `ProductoModel::obtenerTodos()` y entregándolo a la vista.
3. **Vista HTML Limpia (`views/modules/productos.php`):**
   - Construida con sintaxis alternativa de PHP (`if (empty($productos)): ... else: ... endif;` y `foreach ($productos as $producto): ... endforeach;`).
4. **Desinfección Obligatoria (`views/helpers.php` y `views/modules/productos.php`):**
   - Aplica `Views\e()` (`htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`) en la totalidad de los campos impresos en la tabla para prevenir vulnerabilidades XSS.
5. **Evidencia de Producto (`docs/uml/diagrama_actividades_productos.puml`):**
   - Incluye el Diagrama de Actividades UML en PlantUML modelando el flujo completo de consulta multirregistro.

## Ejecución rápida

1. Importar `database.sql` en MySQL (puerto `3308`, base de datos `cursophp_adso`).
2. Copiar la carpeta `actividad_transferencia_3_3` en `htdocs` y abrir `http://localhost/actividad_transferencia_3_3/index.php`.
