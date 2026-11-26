<?php
declare(strict_types=1);
require_once __DIR__.'/CarritoOriginator.php';
final class CarritoCaretaker {
 private const LIMITE=10;
 public function __construct(private array &$sesion) { if(!isset($this->sesion['historial_carrito'])) $this->sesion['historial_carrito']=[]; }
 public function registrar(array $carrito):void {
  $memento=(new CarritoOriginator($carrito))->guardar();
  $this->sesion['historial_carrito'][]=$memento;
  if(count($this->sesion['historial_carrito'])>self::LIMITE) array_shift($this->sesion['historial_carrito']);
 }
 public function deshacer(array $actual):array {
  if(!$this->puedeDeshacer()) throw new DomainException('No existen cambios por deshacer.');
  $memento=array_pop($this->sesion['historial_carrito']);
  if(!$memento instanceof CarritoMemento) throw new DomainException('Historial inválido.');
  return (new CarritoOriginator($actual))->restaurar($memento);
 }
 public function puedeDeshacer():bool { return !empty($this->sesion['historial_carrito']); }
 public function limpiar():void { $this->sesion['historial_carrito']=[]; }
}
