<?php
declare(strict_types=1);
require_once __DIR__.'/SinDescuento.php';
require_once __DIR__.'/DescuentoPorcentaje.php';
require_once __DIR__.'/DescuentoFijo.php';
final class Promociones {
 public static function obtener(string $codigo): IDescuento {
  return match($codigo) {
   'ninguna'=>new SinDescuento(),
   'porcentaje10'=>new DescuentoPorcentaje(10),
   'fijo15'=>new DescuentoFijo(15),
   default=>throw new InvalidArgumentException('Promoción desconocida.')
  };
 }
 public static function opciones():array { return ['ninguna'=>'Sin descuento','porcentaje10'=>'10% de descuento','fijo15'=>'$15 de descuento']; }
}
