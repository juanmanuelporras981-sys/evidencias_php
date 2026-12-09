# Proyecto Formativo ADSO - Sistema de Gestion de Inventario (PHP 8.x MVC)

## Estructura de Carpetas
- `config/Database.php`: Conexion singleton PDO al puerto 3308.
- `controllers/`: Controladores de plantilla y navegacion (`PlantillaController.php`, `PaginasController.php`).
- `models/`: Modelo de conexion y enrutamiento seguro (`Conexion.php`, `Enlaces.php`).
- `views/`: Plantilla base (`template.php`) y vistas modulares (`inicio.php`, `catalogo.php`, `registro_cliente.php`, `contacto.php`, `nav.php`, `error404.php`).
- `public/`: Hojas de estilo CSS y scripts JS.
- `sql/base_datos_inventario.sql`: Esquema inicial de base de datos.
- `uml/diagrama_paquetes.puml`: Diagrama de paquetes de la arquitectura fisica en PlantUML.
- `index.php`: Front Controller principal.
