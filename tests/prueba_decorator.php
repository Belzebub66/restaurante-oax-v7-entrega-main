<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Services/Catalogo.php';
$pruebas = [
    ['tlayuda',[],65.00],
    ['tlayuda',['quesillo'],80.00],
    ['tlayuda',['tasajo'],90.00],
    ['tlayuda',['quesillo','tasajo'],105.00],
    ['taco',['quesillo'],45.00],
    ['jamaica',[],25.00],
];
foreach ($pruebas as [$id,$extras,$esperado]) {
    $producto = Catalogo::construir($id,$extras);
    $real = $producto->getCost();
    if ($real !== $esperado) { throw new RuntimeException("Error: {$id}, esperado {$esperado}, recibido {$real}"); }
    echo "OK: {$producto->getDescription()} - $" . number_format($real,2) . PHP_EOL;
}
try { Catalogo::construir('jamaica',['tasajo']); throw new RuntimeException('No se rechazó ingrediente inválido.'); }
catch (InvalidArgumentException $e) { echo "OK: bebida rechaza ingrediente no permitido" . PHP_EOL; }
