<?php
declare(strict_types=1);
require_once __DIR__ . '/IProducto.php';
abstract class ProductoDecorator implements IProducto {
    public function __construct(protected IProducto $producto) {}
    public function getDescription(): string { return $this->producto->getDescription(); }
    public function getCost(): float { return $this->producto->getCost(); }
    public function __clone() { $this->producto = clone $this->producto; }
}
