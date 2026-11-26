<?php
declare(strict_types=1);
require_once __DIR__.'/DetalleIterator.php';
final class DetalleCollection implements IteratorAggregate {
 public function __construct(private array $items) { }
 public function getIterator(): Traversable { return new DetalleIterator($this->items); }
}
