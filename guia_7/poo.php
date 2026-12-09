<?php
// ==================================================
// PROGRAMACION ORIENTADA A OBJETOS (POO)
// Archivo: poo.php
// ==================================================
// 1. Declaracion de la Clase (Modelo / Plantilla)
class Automovil {

    // Propiedades: Caracteristicas de la entidad
    public $marca;
    public $modelo;

    // Metodo: Algoritmo interno que opera con las propiedades
    public function mostrar() {
        echo "<p>Hola, soy un $this->marca modelo $this->modelo</p>";
    }
}

// 2. Instanciacion del Primer Objeto (Toyota Corolla)
$a = new Automovil();
$a->marca = "Toyota";
$a->modelo = "Corolla";
$a->mostrar();

// 3. Instanciacion del Segundo Objeto (Hyundai Accent Vision)
$b = new Automovil();
$b->marca = "Hyundai";
$b->modelo = "Accent Vision";
$b->mostrar();

// 4. Instanciacion de un Tercer Objeto (Demostracion de Abstraccion)
$c = new Automovil();
$c->marca = "Mazda";
$c->modelo = "Mazda 2";
$c->mostrar();
?>
