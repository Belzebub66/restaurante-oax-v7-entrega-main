<?php
declare(strict_types=1);
require_once __DIR__ . '/TomadaState.php';
require_once __DIR__ . '/EnCocinaState.php';
require_once __DIR__ . '/ListaState.php';
final class OrderContext {
    private IOrderState $state;
    public function __construct(string $estado) {
        $this->state = match ($estado) {
            'Tomada' => new TomadaState(),
            'En cocina' => new EnCocinaState(),
            'Lista' => new ListaState(),
            default => throw new InvalidArgumentException('Estado de comanda desconocido.')
        };
    }
    public function estado(): string { return $this->state->nombre(); }
    public function avanzar(): string {
        $siguiente = $this->state->siguiente();
        if ($siguiente === null) { throw new DomainException('La comanda ya está lista y no puede avanzar.'); }
        $this->state = $siguiente;
        return $this->state->nombre();
    }
}
