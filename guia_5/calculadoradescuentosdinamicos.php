<?php



declare(strict_types=1);

// En el navegador la salida se muestra como texto plano (sin HTML)
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

$tarifaBase = 0.10;
$limiteVolumen = 1000;
$descuentoVolumen = 0.05;
$totalClientes = 10;

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
$totalPeticiones = 0;
$totalLote = 0.0;

// Rellena con espacios contando bien las tildes (str_pad cuenta bytes, no letras)
$alinear = static fn (string $texto, int $ancho): string
    => str_pad($texto, $ancho + strlen($texto) - mb_strlen($texto));

$formatoFila = '%-12s%s%11s%9s%11s%13s' . PHP_EOL;
$separador = str_repeat('-', 67) . PHP_EOL;

echo 'FACTURACIÓN DEL LOTE - ' . $totalClientes . ' CLIENTES' . PHP_EOL;
echo $separador;
printf($formatoFila, 'Cliente', $alinear('Día', 11), 'Peticiones', 'Tarifa', 'Desc. vol.', 'Valor');
echo $separador;

for ($i = 1; $i <= $totalClientes; $i++) {
    $dia = $dias[array_rand($dias)];
    $peticiones = random_int(100, 2000);

    $tarifa = match ($dia) {
        'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes' => $tarifaBase,
        'Sábado' => $tarifaBase * 0.80,
        'Domingo' => $tarifaBase * 0.50,
        default => throw new InvalidArgumentException("Día no válido: {$dia}"),
    };

    $aplicaDescuento = $peticiones > $limiteVolumen;
    $valor = $peticiones * $tarifa;

    if ($aplicaDescuento) {
        $valor *= 1 - $descuentoVolumen;
    }

    $valor = round($valor, 2);
    $totalPeticiones += $peticiones;
    $totalLote += $valor;

    printf(
        $formatoFila,
        "Cliente {$i}",
        $alinear($dia, 11),
        number_format($peticiones),
        '$' . number_format($tarifa, 2),
        $aplicaDescuento ? ($descuentoVolumen * 100) . ' %' : '-',
        '$' . number_format($valor, 2)
    );
}

echo $separador;
echo 'Total peticiones: ' . number_format($totalPeticiones) . PHP_EOL;
echo 'Total del lote:   $' . number_format($totalLote, 2) . PHP_EOL;
?>