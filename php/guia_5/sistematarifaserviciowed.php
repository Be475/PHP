<?php

declare(strict_types=1);

const TARIFA_BASE = 0.10; // Valor por petición en días laborales

/**
 * Calcula el valor a facturar en un ciclo.
 * $consumo: día de la semana => número de peticiones de ese día.
 */
function calcularFacturacion(array $consumo): float
{
    $total = 0.0;
    $totalPeticiones = 0;

    foreach ($consumo as $dia => $peticiones) {
        $tarifa = match (mb_strtolower($dia)) {
            'lunes', 'martes', 'miércoles', 'jueves', 'viernes' => TARIFA_BASE,
            'sábado'  => TARIFA_BASE * 0.80, // 20 % de descuento
            'domingo' => TARIFA_BASE * 0.50, // 50 % de descuento
            default   => throw new InvalidArgumentException("Día no válido: $dia"),
        };

        $total += $peticiones * $tarifa;
        $totalPeticiones += $peticiones;
    }

    // Descuento adicional del 5 % si el ciclo supera las 1.000 peticiones
    if ($totalPeticiones > 1000) {
        $total *= 0.95;
    }

    return round($total, 2);
}

// Ejemplo de uso
$consumo = [
    'Lunes'     => 200,
    'Martes'    => 150,
    'Miércoles' => 180,
    'Jueves'    => 120,
    'Viernes'   => 250,
    'Sábado'    => 100,
    'Domingo'   => 60,
];

echo 'Peticiones del ciclo: ' . array_sum($consumo) . '<br>';
echo 'Total a facturar: $' . number_format(calcularFacturacion($consumo), 2) . '<br>';
?>