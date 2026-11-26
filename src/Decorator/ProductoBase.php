<?php
declare(strict_types=1);
require_once __DIR__ . '/IProducto.php';
final class ProductoBase implements IProducto {
    public function __construct(private string $nombre, private float $precio) {}
    public function getDescription(): string { return $this->nombre; }
    public function getCost(): float { return $this->precio; }
}
