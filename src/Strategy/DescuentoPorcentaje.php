<?php
declare(strict_types=1);
require_once __DIR__.'/IDescuento.php';
final class DescuentoPorcentaje implements IDescuento {
 public function __construct(private float $porcentaje) { if($porcentaje<0 || $porcentaje>100) throw new InvalidArgumentException('Porcentaje inválido.'); }
 public function calcular(float $subtotal):float { return round(max(0,$subtotal)*$this->porcentaje/100,2); }
 public function nombre():string { return 'Descuento del '.($this->porcentaje+0).'%'; }
}
