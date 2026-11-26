<?php
declare(strict_types=1);
require_once __DIR__ . '/IObservadorPedido.php';

final class Pedido {
    private const ESTADOS = ['Tomada', 'En cocina', 'Lista'];

    /** @var IObservadorPedido[] */
    private array $observadores = [];

    public function __construct(private int $idComanda, private string $estado) {
        if ($idComanda < 1 || !in_array($estado, self::ESTADOS, true)) {
            throw new InvalidArgumentException('Datos de pedido inválidos.');
        }
    }

    public function idComanda(): int {
        return $this->idComanda;
    }

    public function estado(): string {
        return $this->estado;
    }

    public function suscribir(IObservadorPedido $observador): void {
        if (!in_array($observador, $this->observadores, true)) {
            $this->observadores[] = $observador;
        }
    }

    public function desuscribir(IObservadorPedido $observador): void {
        $this->observadores = array_values(array_filter(
            $this->observadores,
            static fn(IObservadorPedido $suscriptor): bool => $suscriptor !== $observador
        ));
    }

    public function cambiarEstado(string $nuevoEstado): void {
        if (!in_array($nuevoEstado, self::ESTADOS, true)) {
            throw new InvalidArgumentException('Estado de pedido inválido.');
        }
        if ($nuevoEstado === $this->estado) {
            return;
        }
        if (!(($this->estado === 'Tomada' && $nuevoEstado === 'En cocina')
            || ($this->estado === 'En cocina' && $nuevoEstado === 'Lista'))) {
            throw new DomainException('La transición de estado del pedido no es válida.');
        }

        $estadoAnterior = $this->estado;
        $this->estado = $nuevoEstado;
        if ($estadoAnterior !== 'En cocina' || $nuevoEstado !== 'Lista') {
            return;
        }

        foreach ($this->observadores as $observador) {
            $observador->actualizar($this, $estadoAnterior, $nuevoEstado);
        }
    }
}
