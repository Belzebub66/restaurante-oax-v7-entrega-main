<?php
declare(strict_types=1);
final class DetalleIterator implements Iterator {
 private int $posicion=0;
 public function __construct(private array $items) { $this->items=array_values($items); }
 public function current():mixed { return $this->items[$this->posicion]; }
 public function key():int { return $this->posicion; }
 public function next():void { ++$this->posicion; }
 public function rewind():void { $this->posicion=0; }
 public function valid():bool { return isset($this->items[$this->posicion]); }
}
