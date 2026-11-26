<?php
declare(strict_types=1);
interface IObservadorPedido {
    public function actualizar(Pedido $pedido, string $estadoAnterior, string $estadoNuevo): void;
}
