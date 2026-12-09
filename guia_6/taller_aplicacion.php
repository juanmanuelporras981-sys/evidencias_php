<?php

declare(strict_types=1);

// 1. Clase base abstracta con propiedades privadas
abstract class CuentaBancaria
{
    public function __construct(
        private string $numeroCuenta,
        private string $titular,
        private float $saldo = 0.0
    ) {
        if (empty(trim($numeroCuenta)) || empty(trim($titular))) {
            throw new InvalidArgumentException("El numero de cuenta y el titular son obligatorios.");
        }
        if ($saldo < 0) {
            throw new InvalidArgumentException("El saldo inicial no puede ser negativo.");
        }
    }

    // 2. Metodos principales
    public function depositar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException("El monto a depositar debe ser mayor a cero.");
        }
        $this->saldo += $monto;
    }

    // 4. Polimorfismo: cada clase hija definira su propia regla de retiro
    abstract public function retirar(float $monto): void;

    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    public function getInfoCuenta(): string
    {
        return "Cuenta: {$this->numeroCuenta} | Titular: {$this->titular} | Saldo: $" . number_format($this->saldo, 2);
    }

    // Metodo protegido para que las clases hijas puedan actualizar el saldo privado de forma segura
    protected function actualizarSaldo(float $nuevoSaldo): void
    {
        $this->saldo = $nuevoSaldo;
    }
}

// 3. Clase hija: Cuenta de Ahorros (interes mensual del 0.5%)
class CuentaAhorros extends CuentaBancaria
{
    private const INTERES_MENSUAL = 0.005; // 0.5%

    public function aplicarInteresMensual(): void
    {
        $interes = $this->consultarSaldo() * self::INTERES_MENSUAL;
        $this->depositar($interes);
    }

    public function retirar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException("El monto a retirar debe ser mayor a cero.");
        }
        if ($monto > $this->consultarSaldo()) {
            throw new Exception("Fondos insuficientes en la Cuenta de Ahorros.");
        }
        $this->actualizarSaldo($this->consultarSaldo() - $monto);
    }
}

// 3. Clase hija: Cuenta Corriente (sobregiro hasta $500.000)
class CuentaCorriente extends CuentaBancaria
{
    private const LIMITE_SOBREGIRO = 500000.0;

    public function retirar(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException("El monto a retirar debe ser mayor a cero.");
        }
        if ($monto > ($this->consultarSaldo() + self::LIMITE_SOBREGIRO)) {
            throw new Exception("El monto excede el saldo disponible mas el limite de sobregiro ($500.000).");
        }
        $this->actualizarSaldo($this->consultarSaldo() - $monto);
    }
}


try {
    echo "PRUEBA CUENTA DE AHORROS\n";
    $ahorros = new CuentaAhorros("AH-1001", "Laura Gomez", 1000000);
    $ahorros->depositar(200000);
    $ahorros->aplicarInteresMensual(); // Aplica el 0.5% sobre $1.200.000 ($6.000)
    $ahorros->retirar(500000);
    echo $ahorros->getInfoCuenta() . "\n\n";

    echo " PRUEBA CUENTA CORRIENTE \n";
    $corriente = new CuentaCorriente("CC-2002", "Carlos Ruiz", 300000);
    $corriente->retirar(700000); // Usa $400.000 del sobregiro permitido
    echo $corriente->getInfoCuenta() . "\n";

   
    $corriente->retirar(200000);

} catch (InvalidArgumentException $e) {
    echo "Error de validacion: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Error en la operacion: " . $e->getMessage() . "\n";
}