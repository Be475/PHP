<?php

declare(strict_types=1);

/**
 * Suma los productos del carrito, aplica el descuento y retorna el total a pagar.
 * El descuento va en decimal: 0.10 = 10 %.
 */
function procesarPedido(array $productos, float $descuento): float
{
    $subtotal = 0.0;

    foreach ($productos as $producto) {
        $subtotal += $producto['precio'] * $producto['cantidad'];
    }

    return $subtotal - ($subtotal * $descuento);
}

// Datos del carrito
$productos = [
    ['nombre' => 'Camiseta', 'precio' => 45000.0,  'cantidad' => 2],
    ['nombre' => 'Pantalón', 'precio' => 120000.0, 'cantidad' => 1],
    ['nombre' => 'Gorra',    'precio' => 30000.0,  'cantidad' => 3],
];
$descuento = 0.10;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; }
        .derecha { text-align: right; }
        .total { font-size: 1.2em; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Factura</h1>

    <table>
        <tr>
            <th>Producto</th>
            <th class="derecha">Cant.</th>
            <th class="derecha">Precio</th>
            <th class="derecha">Valor</th>
        </tr>
        <?php foreach ($productos as $producto): ?>
        <tr>
            <td><?= htmlspecialchars($producto['nombre']) ?></td>
            <td class="derecha"><?= $producto['cantidad'] ?></td>
            <td class="derecha">$<?= number_format($producto['precio'], 2, ',', '.') ?></td>
            <td class="derecha">$<?= number_format($producto['precio'] * $producto['cantidad'], 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p>Subtotal: $<?= number_format(procesarPedido($productos, 0.0), 2, ',', '.') ?></p>
    <p>Descuento: <?= $descuento * 100 ?> %</p>
    <p class="total">Total a pagar: $<?= number_format(procesarPedido($productos, $descuento), 2, ',', '.') ?></p>
</body>
</html>