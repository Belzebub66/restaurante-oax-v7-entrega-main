<?php
declare(strict_types=1);
require_once __DIR__.'/../../repositories/ComandaRepository.php';
require_once __DIR__.'/../Command/MeseroInvoker.php';
require_once __DIR__.'/../Command/PlaceOrderCommand.php';
require_once __DIR__.'/../Factory/CashPaymentFactory.php';
require_once __DIR__.'/../Factory/CardPaymentFactory.php';
require_once __DIR__.'/../Strategy/Promociones.php';
require_once __DIR__.'/../Builder/PedidoEntrega.php';
final class RestauranteFacade {
 public function __construct(private ComandaRepository $repo) {}
 public function confirmar(array $lineas, float $subtotal, string $promocion, ?int $idUsuario=null, ?string $referencia=null, ?int $idEmpleadoRegistro=null, ?PedidoEntrega $entrega=null):int {
  if(!$lineas) throw new InvalidArgumentException('Agrega productos antes de confirmar.');
  if($entrega!==null && ($idUsuario===null || $idEmpleadoRegistro!==null)) throw new InvalidArgumentException('La entrega a domicilio requiere un pedido de cliente registrado.');
  $estrategia=Promociones::obtener($promocion);
  $descuento=$estrategia->calcular($subtotal);
  return $this->repo->crear($lineas,round($subtotal-$descuento,2),$subtotal,$descuento,$promocion,$idUsuario,$referencia,$idEmpleadoRegistro,$entrega);
 }
 public function avanzar(int $id):string {
  $mesero=new MeseroInvoker();
  $mesero->setCommand(new PlaceOrderCommand(new CocinaReceiver($this->repo),$id));
  return $mesero->enviarOrden();
 }
 public function cobrar(int $id,string $metodo,array $datos,int $idEmpleado):void {
  $recibido = null;
  if($metodo==='efectivo') {
   $recibido=$this->numeroValido($datos['efectivo_recibido']??null,'Efectivo recibido');
   $fabrica=new CashPaymentFactory($recibido);
  } elseif($metodo==='tarjeta') {
   $credito=$this->numeroValido($datos['credito']??null,'Crédito simulado');
   $activa=isset($datos['activa']) && $datos['activa']==='1';
   $fabrica=new CardPaymentFactory($activa,$credito);
  } else throw new InvalidArgumentException('Método de pago inválido.');
  $pago=$fabrica->createPayment();
  $this->repo->registrarPago($id,$metodo,static fn(float $total):bool=>$pago->pay($total),$recibido,$idEmpleado);
 }
 private function numeroValido(mixed $dato,string $campo):float {
  $valor=filter_var($dato,FILTER_VALIDATE_FLOAT);
  if($valor===false || $valor===null || !is_finite((float)$valor) || $valor<0 || $valor>1000000) throw new InvalidArgumentException($campo.' inválido.');
  return (float)$valor;
 }
}
