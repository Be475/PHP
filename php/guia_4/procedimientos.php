<?php

declare(strict_types=1);

/**
 * Imprime un mensaje de bienvenida en mayúsculas.
 */
function darBienvenida(string $nombreCompleto): void
{
    echo mb_strtoupper('Bienvenido, ' . $nombreCompleto) . '<br>';
}

/**
 * Calcula la edad a partir del año de nacimiento.
 */
function calcularEdad(int $anioNacimiento): int
{
    $anioActual = (int) date('Y');

    return $anioActual - $anioNacimiento;
}

// Ejemplo de uso
darBienvenida('María Pérez');
echo 'Edad: ' . calcularEdad(1995) . ' años<br>';
?>