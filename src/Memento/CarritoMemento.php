<?php
declare(strict_types=1);
final class CarritoMemento {
 public function __construct(private array $datos) {}
 public function restaurar():array { return array_map(static fn(array $x):array=>['id'=>$x['id'],'extras'=>array_values($x['extras']),'cantidad'=>$x['cantidad']], $this->datos); }
}
