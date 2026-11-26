<?php
declare(strict_types=1);
require_once __DIR__ . '/../Decorator/IProducto.php';

final class ProductoCompuesto implements IProducto {
    /** @var IProducto[] */
    private array $productos = [];

    public function __construct(private string $nombre, private float $ahorro = 0.0) {
        if (!is_finite($ahorro) || $ahorro < 0) {
            throw new InvalidArgumentException('El ahorro del paquete debe ser válido.');
        }
    }

    public function agregar(IProducto $producto): void {
        $this->productos[] = $producto;
    }

    public function quitar(int $indice): IProducto {
        if (!array_key_exists($indice, $this->productos)) {
            throw new InvalidArgumentException('El producto no existe en el paquete.');
        }
        return array_splice($this->productos, $indice, 1)[0];
    }

    public function getDescription(): string {
        if (!$this->productos) {
            return $this->nombre;
        }
        $componentes = array_map(
            static fn(IProducto $producto): string => $producto->getDescription(),
            $this->productos
        );
        return $this->nombre . ': ' . implode(' + ', $componentes);
    }

    public function getCost(): float {
        $subtotal = array_sum(array_map(
            static fn(IProducto $producto): float => $producto->getCost(),
            $this->productos
        ));
        return round(max(0.0, $subtotal - $this->ahorro), 2);
    }

    public function __clone() {
        foreach ($this->productos as $indice => $producto) {
            $this->productos[$indice] = clone $producto;
        }
    }
}
