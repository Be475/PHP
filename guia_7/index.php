<?php

declare(strict_types=1);

require_once 'clases/Automovil.php';

try {
    // Primer objeto
    $a = new Automovil();
    $a->setMarca('Toyota');
    $a->setModelo('Corolla');
    $a->mostrar();

    // Segundo objeto
    $b = new Automovil();
    $b->setMarca('Hyundai');
    $b->setModelo('Accent Vision');
    $b->mostrar();

    // Tercer objeto
    $c = new Automovil();
    $c->setMarca('Mazda');
    $c->setModelo('Mazda 2');
    $c->mostrar();

    // Uso de los getters
    echo '<p>El tercer automóvil es un ' . htmlspecialchars($c->getMarca())
        . ' ' . htmlspecialchars($c->getModelo()) . '.</p>';
} catch (InvalidArgumentException $e) {
    echo '<p>Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
}
?>