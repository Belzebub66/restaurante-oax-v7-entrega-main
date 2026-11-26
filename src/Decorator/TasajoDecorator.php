<?php
declare(strict_types=1);
require_once __DIR__ . '/ProductoDecorator.php';
final class TasajoDecorator extends ProductoDecorator {
    public function getDescription(): string { return $this->producto->getDescription() . ', tasajo'; }
    public function getCost(): float { return $this->producto->getCost() + 25.00; }
}
