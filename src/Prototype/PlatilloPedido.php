<?php
declare(strict_types=1);
require_once __DIR__ . '/../Decorator/IProducto.php';

final class PlatilloPedido {
    public function __construct(
        private string $idProducto,
        private array $extras,
        private int $cantidad,
        private IProducto $producto
    ) {
        if ($idProducto === '' || $cantidad < 1 || $cantidad > 20) {
            throw new InvalidArgumentException('Los datos del platillo del pedido son inválidos.');
        }
    }

    public function producto(): IProducto {
        return $this->producto;
    }

    public function comoLinea(): array {
        $unitario = $this->producto->getCost();
        return [
            'id'=>$this->idProducto,
            'extras'=>$this->extras,
            'cantidad'=>$this->cantidad,
            'descripcion'=>$this->producto->getDescription(),
            'unitario'=>$unitario,
            'subtotal'=>round($unitario * $this->cantidad, 2),
        ];
    }

    public function __clone() {
        $this->producto = clone $this->producto;
        $this->extras = array_values($this->extras);
    }
}
