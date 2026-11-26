<?php
declare(strict_types=1);
require_once __DIR__ . '/../../repositories/ComandaRepository.php';
require_once __DIR__ . '/../State/OrderContext.php';
require_once __DIR__ . '/../Observer/Pedido.php';
require_once __DIR__ . '/../Observer/NotificadorMeseros.php';
final class CocinaReceiver {
    public function __construct(private ComandaRepository $repo) {}
    public function preparar(int $idComanda): string {
        $actual = $this->repo->buscar($idComanda);
        if ($actual === null) { throw new InvalidArgumentException('No existe esa comanda.'); }
        $context = new OrderContext($actual['estado']);
        $nuevo = $context->avanzar();
        $pedido = new Pedido($idComanda, $actual['estado']);
        $pedido->suscribir(new NotificadorMeseros($this->repo));
        if (!$this->repo->cambiarEstado($idComanda, $actual['estado'], $nuevo, static function () use ($pedido, $nuevo): void {
            $pedido->cambiarEstado($nuevo);
        })) {
            throw new DomainException('La comanda cambió. Actualiza la página e inténtalo otra vez.');
        }
        return $nuevo;
    }
}
