<?php
declare(strict_types=1);

// Clase Padre
abstract class Empleado {
    protected string $nombre;
    protected float $salarioBase;

    public function __construct(string $nombre, float $salarioBase) {
        $this->nombre = $nombre;
        $this->salarioBase = $salarioBase;
    }

    // Metodo abstracto que obliga al Polimorfismo en clases hijas
    abstract public function calcularSalario(): float;
}

// Clase Hija 1
class EmpleadoPlanta extends Empleado {
    private float $bonificacion;

    public function __construct(string $nombre, float $salarioBase, float $bonificacion) {
        parent::__construct($nombre, $salarioBase);
        $this->bonificacion = $bonificacion;
    }

    public function calcularSalario(): float {
        return $this->salarioBase + $this->bonificacion;
    }
}

// Clase Hija 2
class EmpleadoContratista extends Empleado {
    private int $horasTrabajadas;
    private float $valorHora;

    public function __construct(string $nombre, int $horas, float $valorHora) {
        parent::__construct($nombre, 0.0);
        $this->horasTrabajadas = $horas;
        $this->valorHora = $valorHora;
    }

    public function calcularSalario(): float {
        return $this->horasTrabajadas * $this->valorHora;
    }
}

$emp1 = new EmpleadoPlanta('Ana Lopez', 2000000.0, 300000.0);
$emp2 = new EmpleadoContratista('Pedro Perez', 80, 25000.0);

echo $emp1->calcularSalario(); // 2300000.0
echo $emp2->calcularSalario(); // 2000000.0
?>