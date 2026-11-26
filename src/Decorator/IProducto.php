<?php
declare(strict_types=1);
interface IProducto {
    public function getDescription(): string;
    public function getCost(): float;
}
