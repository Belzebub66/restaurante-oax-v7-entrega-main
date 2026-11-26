<?php
declare(strict_types=1);
require_once __DIR__.'/CarritoMemento.php';
final class CarritoOriginator {
 public function __construct(private array $datos) {}
 public function guardar():CarritoMemento { return new CarritoMemento($this->datos); }
 public function restaurar(CarritoMemento $memento):array { $this->datos=$memento->restaurar(); return $this->datos; }
}
