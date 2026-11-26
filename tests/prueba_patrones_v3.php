<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Strategy/Promociones.php';
require_once __DIR__.'/../src/Iterator/DetalleCollection.php';
require_once __DIR__.'/../src/Memento/CarritoCaretaker.php';
require_once __DIR__.'/../src/Singleton/AppSettings.php';
require_once __DIR__.'/../src/TemplateMethod/TicketCliente.php';
require_once __DIR__.'/../src/TemplateMethod/TicketCocina.php';
require_once __DIR__.'/../src/Factory/CashPaymentFactory.php';
function verificar(bool $ok,string $descripcion):void {if(!$ok) throw new RuntimeException('Falló '.$descripcion);echo 'OK '.$descripcion.PHP_EOL;}
verificar(Promociones::obtener('porcentaje10')->calcular(200)===20.0,'Strategy porcentaje');
verificar(Promociones::obtener('fijo15')->calcular(10)===10.0,'Strategy tope de descuento');
$coleccion=new DetalleCollection([['descripcion'=>'Tlayuda','cantidad'=>1,'subtotal'=>65],['descripcion'=>'Jamaica','cantidad'=>2,'subtotal'=>50]]);
$contados=0;foreach($coleccion as $l) $contados++;
verificar($contados===2,'Iterator recorre detalles');
$session=[];$cuidador=new CarritoCaretaker($session);$original=[['id'=>'tlayuda','extras'=>[],'cantidad'=>1]];
$cuidador->registrar($original);$restaurado=$cuidador->deshacer([]);
verificar($restaurado===$original && !$cuidador->puedeDeshacer(),'Memento restaura carrito');
verificar(AppSettings::instancia()===AppSettings::instancia(),'Singleton instancia única');
$c=['id_comanda'=>1,'fecha'=>'2026-11-21','estado'=>'Lista','total'=>90,'subtotal'=>105,'descuento'=>15];
$lines=[['descripcion'=>'Tlayuda sencilla','cantidad'=>1,'subtotal'=>105]];
$a=(new TicketCliente())->generar($c,$lines);$b=(new TicketCocina())->generar($c,$lines);
verificar(str_contains($a,'TICKET CLIENTE') && str_contains($a,'-$15.00') && str_contains($b,'COCINA'),'Template Method variantes de ticket');
verificar(!(new CashPaymentFactory(50))->createPayment()->pay(105),'Pago insuficiente sigue rechazado');
echo 'Todas las pruebas de los seis patrones nuevos (sin MariaDB) completadas.'.PHP_EOL;
