<?php
declare(strict_types=1);
require_once __DIR__ . '/PlatilloPedido.php';
require_once __DIR__ . '/../Services/Catalogo.php';
require_once __DIR__ . '/../Builder/PedidoEntregaBuilder.php';

final class Orden {
    /** @param PlatilloPedido[] $platillos */
    private function __construct(
        private ?int $id,
        private string $estado,
        private string $promocion,
        private array $platillos,
        private ?PedidoEntrega $entrega
    ) {}

    public static function desdeDatos(array $comanda, array $detalles, ?array $datosEntrega = null): self {
        $id = filter_var($comanda['id_comanda'] ?? null, FILTER_VALIDATE_INT);
        $estado = (string)($comanda['estado'] ?? '');
        $promocion = (string)($comanda['promocion'] ?? 'ninguna');
        $tipo = (string)($comanda['tipo_pedido'] ?? '');
        if ($id === false || $id === null || $id < 1 || $estado === '' || $promocion === '') {
            throw new InvalidArgumentException('No se pudieron cargar los datos de la orden original.');
        }
        if (!$detalles) {
            throw new DomainException('La orden original no contiene platillos para repetir.');
        }

        $platillos = [];
        foreach ($detalles as $detalle) {
            $idProducto = (string)($detalle['producto_id'] ?? '');
            $extras = $detalle['extras'] ?? [];
            if (!is_array($extras)) {
                throw new DomainException('No se pudieron cargar los ingredientes del pedido original.');
            }
            $extras = array_values(array_unique(array_map('strval', $extras)));
            $cantidad = filter_var($detalle['cantidad'] ?? null, FILTER_VALIDATE_INT);
            if ($cantidad === false || $cantidad === null || $cantidad < 1 || $cantidad > 20) {
                throw new DomainException('El pedido original contiene una cantidad inválida.');
            }
            $producto = Catalogo::construir($idProducto, $extras);
            $platillos[] = new PlatilloPedido($idProducto, $extras, $cantidad, $producto);
        }

        $entrega = null;
        if ($tipo === 'entrega') {
            if ($datosEntrega === null) {
                throw new DomainException('Faltan los datos de entrega del pedido original.');
            }
            $entrega = (new PedidoEntregaBuilder())
                ->conDestinatario((string)($datosEntrega['destinatario'] ?? ''))
                ->conTelefono((string)($datosEntrega['telefono'] ?? ''))
                ->conDomicilio((string)($datosEntrega['domicilio'] ?? ''))
                ->conReferencias((string)($datosEntrega['referencias'] ?? ''))
                ->construir();
        } elseif ($tipo !== 'cliente') {
            throw new DomainException('Solo se pueden duplicar pedidos de clientes.');
        }

        return new self((int)$id, $estado, $promocion, $platillos, $entrega);
    }

    public function duplicar(): self {
        $copia = clone $this;
        $copia->id = null;
        $copia->estado = 'Tomada';
        return $copia;
    }

    public function id(): ?int {
        return $this->id;
    }

    public function estado(): string {
        return $this->estado;
    }

    public function promocion(): string {
        return $this->promocion;
    }

    /** @return PlatilloPedido[] */
    public function platillos(): array {
        return $this->platillos;
    }

    public function lineas(): array {
        return array_map(
            static fn(PlatilloPedido $platillo): array => $platillo->comoLinea(),
            $this->platillos
        );
    }

    public function subtotal(): float {
        return round(array_sum(array_column($this->lineas(), 'subtotal')), 2);
    }

    public function entrega(): ?PedidoEntrega {
        return $this->entrega;
    }

    public function asignarNuevoId(int $id): void {
        if ($this->id !== null || $id < 1 || $this->estado !== 'Tomada') {
            throw new LogicException('La copia de la orden no está lista para recibir un folio.');
        }
        $this->id = $id;
    }

    public function __clone() {
        foreach ($this->platillos as $indice => $platillo) {
            $this->platillos[$indice] = clone $platillo;
        }
        if ($this->entrega !== null) {
            $this->entrega = clone $this->entrega;
        }
    }
}
