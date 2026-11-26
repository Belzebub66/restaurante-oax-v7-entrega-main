<?php
declare(strict_types=1);
require_once __DIR__.'/bootstrap.php';
$empleado = exigirRol('empleado');
require_once __DIR__.'/src/Facade/RestauranteFacade.php';
if($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: index.php');exit; }
validarToken();
$accion=(string)($_POST['accion']??'');
$destino=$accion==='avanzar'?'cocina.php':'caja.php';
try {
 $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
 if($id===false || $id===null || $id<1) throw new InvalidArgumentException('Folio inválido.');
 $facade=new RestauranteFacade(new ComandaRepository(conexion()));
 if($accion==='avanzar') {
  $estado=$facade->avanzar($id);
  mensaje("Comanda #{$id}: {$estado}.",'ok');
 } elseif($accion==='cobrar') {
  $metodo=(string)($_POST['metodo']??'');
  $facade->cobrar($id,$metodo,$_POST,(int)$empleado['id_usuario']);
  mensaje("Cobro del pedido #{$id} registrado.",'ok');
 } else throw new InvalidArgumentException('Operación desconocida.');
} catch(InvalidArgumentException|DomainException|LogicException $e) { mensaje($e->getMessage(),'error'); }
catch(Throwable $e) { error_log($e->getMessage()); mensaje('No se pudo completar la operación. Verifica la base de datos.','error'); }
header('Location: '.$destino);exit;
