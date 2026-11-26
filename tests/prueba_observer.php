<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Observer/Pedido.php';

final class ObservadorPedidoPrueba implements IObservadorPedido {
    public array $cambios = [];

    public function actualizar(Pedido $pedido, string $estadoAnterior, string $estadoNuevo): void {
        $this->cambios[] = [$pedido->idComanda(), $estadoAnterior, $estadoNuevo];
    }
}

function verificarObserver(bool $condicion, string $descripcion): void {
    if (!$condicion) {
        throw new RuntimeException('Falló ' . $descripcion);
    }
    echo 'OK ' . $descripcion . PHP_EOL;
}

$pedido = new Pedido(42, 'Tomada');
$observador = new ObservadorPedidoPrueba();
$pedido->suscribir($observador);
$pedido->cambiarEstado('En cocina');
verificarObserver($observador->cambios === [], 'no notifica al iniciar la preparación');

$pedido->cambiarEstado('Lista');
verificarObserver(
    $observador->cambios === [[42, 'En cocina', 'Lista']],
    'notifica cuando el pedido pasa de cocina a listo'
);
$pedido->cambiarEstado('Lista');
verificarObserver(count($observador->cambios) === 1, 'no repite avisos si el estado no cambia');

$pedido->desuscribir($observador);
$otroPedido = new Pedido(43, 'En cocina');
$otroPedido->suscribir($observador);
$otroPedido->desuscribir($observador);
$otroPedido->cambiarEstado('Lista');
verificarObserver(count($observador->cambios) === 1, 'deja de notificar al suscriptor eliminado');

try {
    $otroPedido->cambiarEstado('En cocina');
    throw new RuntimeException('Se aceptó una transición de estado inválida.');
} catch (DomainException $e) {
    verificarObserver(true, 'rechaza transiciones de estado inválidas');
}
try {
    $otroPedido->cambiarEstado('Cancelada');
    throw new RuntimeException('Se aceptó un estado de pedido inválido.');
} catch (InvalidArgumentException $e) {
    verificarObserver(true, 'rechaza estados que no existen');
}
