<?php
declare(strict_types=1);
require_once __DIR__.'/../Iterator/DetalleCollection.php';
require_once __DIR__.'/../Singleton/AppSettings.php';
abstract class TicketTemplate {
 final public function generar(array $comanda, array $lineas):string {
  $salida=$this->encabezado($comanda)."\n";
  foreach(new DetalleCollection($lineas) as $linea) $salida.=$this->formatearLinea($linea)."\n";
  if ($this->mostrarTotales()) {
      $subtotal=(float)($comanda['subtotal']??$comanda['total']);
      $descuento=(float)($comanda['descuento']??0);
      $salida.='Subtotal: $'.number_format($subtotal,2)."\n";
      if($descuento>0) $salida.='Descuento: -$'.number_format($descuento,2)."\n";
      $salida.='Total: $'.number_format((float)$comanda['total'],2).' '.AppSettings::instancia()->moneda()."\n";
  }
  return $salida.$this->datosPago().$this->pie();
 }
 protected function mostrarTotales(): bool { return true; }
 protected function datosPago(): string { return ''; }
 abstract protected function encabezado(array $comanda):string;
 abstract protected function formatearLinea(array $linea):string;
 abstract protected function pie():string;
}
