<?php
declare(strict_types=1);

$empresaNombre = "GirardotCloud Soluciones Turísticas";
$anioFundacion = 2021;

$servicio = [
    "nombre" => "Portal de Reservas y Check-in Digital para Hoteles y Cabañas",
    "precio" => 1450000.00,
    "disponible" => true,
    "categoria" => "Software de Gestión Turística"
];

$servicioObj = (object) $servicio;

$estadoTexto = $servicioObj->disponible ? "Disponible para implementación" : "No disponible";
$precioFormateado = "$" . number_format($servicioObj->precio, 0, ",", ".") . " COP";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha Técnica - <?= htmlspecialchars($empresaNombre, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <h2>Ficha Técnica del Servicio - <?= htmlspecialchars($servicioObj->nombre, ENT_QUOTES, 'UTF-8') ?></h2>
    <br>
    <strong>Empresa:</strong> <?= htmlspecialchars($empresaNombre, ENT_QUOTES, 'UTF-8') ?>
    <br>
    <strong>Año de fundación:</strong> <?= $anioFundacion ?>
    <br>
    <strong>Servicio:</strong> <?= htmlspecialchars($servicioObj->nombre, ENT_QUOTES, 'UTF-8') ?>
    <br>
    <strong>Categoría:</strong> <?= htmlspecialchars($servicioObj->categoria, ENT_QUOTES, 'UTF-8') ?>
    <br>
    <strong>Precio:</strong> <?= $precioFormateado ?>
    <br>
    <strong>Disponibilidad:</strong> <?= $estadoTexto ?>
</body>
</html>