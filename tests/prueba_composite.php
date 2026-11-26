<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Services/Carrito.php';

function verificarComposite(bool $condicion, string $descripcion): void {
    if (!$condicion) {
        throw new RuntimeException('Falló ' . $descripcion);
    }
    echo 'OK ' . $descripcion . PHP_EOL;
}

$combo = Catalogo::construir('combo_tlayuda', []);
verificarComposite($combo instanceof ProductoCompuesto, 'el combo usa Composite');
verificarComposite($combo->getCost() === 85.0, 'precio del combo incluye el ahorro');
verificarComposite(
    str_contains($combo->getDescription(), 'Tlayuda sencilla')
        && str_contains($combo->getDescription(), 'Agua de jamaica'),
    'la descripción incluye sus componentes'
);

$paquete = Catalogo::construir('paquete_familiar', []);
verificarComposite($paquete->getCost() === 160.0, 'el paquete familiar agrega todos sus componentes');
$lineas = Carrito::lineasDe([['id'=>'combo_tlayuda','extras'=>[],'cantidad'=>2]]);
verificarComposite(
    count($lineas) === 1 && $lineas[0]['unitario'] === 85.0 && $lineas[0]['subtotal'] === 170.0,
    'el carrito vende y calcula combos como una línea'
);
verificarComposite(Catalogo::todos()['paquete_familiar']['precio'] === 160.0, 'el catálogo muestra el precio real del paquete');

$compuesto = new ProductoCompuesto('Paquete de prueba');
$compuesto->agregar(new ProductoBase('Tlayuda', 65.0));
$compuesto->agregar(new ProductoBase('Agua', 25.0));
verificarComposite($compuesto->quitar(1)->getDescription() === 'Agua', 'se puede quitar un componente');
verificarComposite($compuesto->getCost() === 65.0, 'el precio se actualiza al quitar un componente');

try {
    Catalogo::construir('combo_tlayuda', ['tasajo']);
    throw new RuntimeException('El combo aceptó un ingrediente no permitido.');
} catch (InvalidArgumentException $e) {
    verificarComposite(true, 'el combo rechaza extras no definidos');
}
