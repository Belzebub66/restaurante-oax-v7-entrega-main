<?php
declare(strict_types=1);
require_once __DIR__ . '/ProductoDecorator.php';
final class QuesilloDecorator extends ProductoDecorator {
    public function getDescription(): string { return $this->producto->getDescription() . ', quesillo'; }
    public function getCost(): float { return $this->producto->getCost() + 15.00; }
}
