<?php
declare(strict_types=1);

$categoria = (object) [
    "id" => 101,
    "nombre" => "hospedaje ejecutivo",
    "impuesto" => 0.19
];

$inventario = [
    [
        "sku" => "serv-001",
        "nombre" => "habitacion suite vista al rio",
        "preciobase" => 250000.00,
        "activo" => true
    ],
    [
        "sku" => "serv-002",
        "nombre" => "pasadia campestre familiar",
        "preciobase" => 85000.00,
        "activo" => false
    ]
];

$preciofinaltemp = $inventario[0]["preciobase"] * (1 + $categoria->impuesto);

echo "<h1>sistema de gestion de servicios - girardot</h1>";
echo "<strong>categoria:</strong> {$categoria->nombre} (id: {$categoria->id})<br>";
echo "<hr>";
echo "sku: " . $inventario[0]["sku"] . "<br>";
echo "servicio: " . $inventario[0]["nombre"] . "<br>";
echo "preciobase: $" . number_format($inventario[0]["preciobase"], 2) . " cop<br>";
echo "precio final: $" . number_format($preciofinaltemp, 2) . " cop<br>";
echo "estado: " . ($inventario[0]["activo"] ? "disponible en sistema" : "agotado") . "<br>";
?>