<?php
declare(strict_types=1);
require_once __DIR__.'/IDescuento.php';
final class SinDescuento implements IDescuento {
 public function calcular(float $subtotal):float { return 0.0; }
 public function nombre():string { return 'Sin descuento'; }
}
