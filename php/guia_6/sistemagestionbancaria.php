<?php

declare(strict_types=1);

// ===================== Clase base =====================
abstract class CuentaBancaria
{
    private string $numeroCuenta;
    private float $saldo;
    private string $titular;

    public function __construct(string $numeroCuenta, string $titular, float $saldoInicial = 0.0)
    {
        if (trim($numeroCuenta) === '') {
            throw new InvalidArgumentException('El número de cuenta no puede estar vacío.');
        }
        if (trim($titular) === '') {
            throw new InvalidArgumentException('El titular no puede estar vacío.');
        }
        if ($saldoInicial < 0) {
            throw new InvalidArgumentException('El saldo inicial no puede ser negativo.');
        }

        $this->numeroCuenta = $numeroCuenta;
        $this->titular      = $titular;
        $this->saldo        = $saldoInicial;
    }

    public function depositar(float $monto): void
    {
        $this->validarMonto($monto);
        $this->saldo += $monto;
    }

    // Cada tipo de cuenta define su propia regla de retiro (polimorfismo)
    abstract public function retirar(float $monto): void;

    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    public function getNumeroCuenta(): string
    {
        return $this->numeroCuenta;
    }

    public function getTitular(): string
    {
        return $this->titular;
    }

    // Permite que las clases hijas cambien el saldo sin hacerlo público
    protected function setSaldo(float $saldo): void
    {
        $this->saldo = $saldo;
    }

    protected function validarMonto(float $monto): void
    {
        if ($monto <= 0) {
            throw new InvalidArgumentException('El monto debe ser mayor que cero.');
        }
    }
}

// ===================== Cuenta de ahorros =====================
class CuentaAhorros extends CuentaBancaria
{
    private const TASA_INTERES = 0.005; // 0.5 % mensual

    public function retirar(float $monto): void
    {
        $this->validarMonto($monto);

        if ($monto > $this->consultarSaldo()) {
            throw new Exception('Fondos insuficientes: la cuenta de ahorros no permite sobregiro.');
        }

        $this->setSaldo($this->consultarSaldo() - $monto);
    }

    public function aplicarInteres(): float
    {
        $interes = round($this->consultarSaldo() * self::TASA_INTERES, 2);
        $this->setSaldo($this->consultarSaldo() + $interes);

        return $interes;
    }
}

// ===================== Cuenta corriente =====================
class CuentaCorriente extends CuentaBancaria
{
    private const LIMITE_SOBREGIRO = 500000.0;

    public function retirar(float $monto): void
    {
        $this->validarMonto($monto);

        if ($monto > $this->consultarSaldo() + self::LIMITE_SOBREGIRO) {
            throw new Exception('El retiro supera el sobregiro permitido de $500.000.');
        }

        $this->setSaldo($this->consultarSaldo() - $monto);
    }
}

// ===================== Funciones para mostrar =====================
function pesos(float $valor): string
{
    $signo = $valor < 0 ? '-$' : '$';
    return $signo . number_format(abs($valor), 2, ',', '.');
}

function mostrarSaldo(CuentaBancaria $cuenta): void
{
    echo $cuenta->getTitular() . ' - Cuenta ' . $cuenta->getNumeroCuenta()
        . ' - Saldo: ' . pesos($cuenta->consultarSaldo()) . '<br>';
}

// ===================== Prueba del sistema =====================
$ahorros   = new CuentaAhorros('1001', 'Ana López', 300000.0);
$corriente = new CuentaCorriente('2001', 'Pedro Pérez', 300000.0);

echo '<h3>1. Saldos iniciales</h3>';
mostrarSaldo($ahorros);
mostrarSaldo($corriente);

echo '<h3>2. Polimorfismo: retiro de $500.000 en ambas cuentas</h3>';
foreach ([$ahorros, $corriente] as $cuenta) {
    echo '<strong>' . get_class($cuenta) . '</strong>: ';
    try {
        $cuenta->retirar(500000.0);
        echo 'retiro aprobado.<br>';
    } catch (Exception $e) {
        echo 'retiro rechazado. ' . $e->getMessage() . '<br>';
    }
    mostrarSaldo($cuenta);
}

echo '<h3>3. Interés mensual en la cuenta de ahorros</h3>';
$interes = $ahorros->aplicarInteres();
echo 'Interés abonado: ' . pesos($interes) . '<br>';
mostrarSaldo($ahorros);

echo '<h3>4. Validaciones</h3>';
try {
    $ahorros->depositar(-50000.0);
} catch (InvalidArgumentException $e) {
    echo 'Error: ' . $e->getMessage() . '<br>';
}

try {
    $corriente->retirar(400000.0);
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . '<br>';
}

try {
    new CuentaAhorros('3001', '', 0.0);
} catch (InvalidArgumentException $e) {
    echo 'Error: ' . $e->getMessage() . '<br>';
}
?>