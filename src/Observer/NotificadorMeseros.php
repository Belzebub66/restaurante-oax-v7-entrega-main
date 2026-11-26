<?php
declare(strict_types=1);
require_once __DIR__ . '/IObservadorPedido.php';
require_once __DIR__ . '/../../repositories/ComandaRepository.php';

final class NotificadorMeseros implements IObservadorPedido {
    public function __construct(private ComandaRepository $repo) {}

    public function actualizar(Pedido $pedido, string $estadoAnterior, string $estadoNuevo): void {
        if ($estadoAnterior === 'En cocina' && $estadoNuevo === 'Lista') {
            $this->repo->notificarMeserosLista($pedido->idComanda());
        }
    }
}
