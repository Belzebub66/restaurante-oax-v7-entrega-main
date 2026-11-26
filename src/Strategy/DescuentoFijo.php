<?php
declare(strict_types=1);
require_once __DIR__.'/IDescuento.php';
final class DescuentoFijo implements IDescuento {
 public function __construct(private float $importe) { if($importe<0) throw new InvalidArgumentException('Descuento inválido.'); }
 public function calcular(float $subtotal):float { return round(min(max(0,$subtotal),$this->importe),2); }
 public function nombre():string { return 'Descuento fijo'; }
}
