<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/State/OrderContext.php';
require_once __DIR__ . '/../src/Factory/CashPaymentFactory.php';
require_once __DIR__ . '/../src/Factory/CardPaymentFactory.php';
require_once __DIR__ . '/../src/Command/MeseroInvoker.php';
function comprobar(bool $ok, string $nombre): void { if (!$ok) { throw new RuntimeException('FALLÓ: '.$nombre); } echo 'OK: '.$nombre.PHP_EOL; }
$orden=new OrderContext('Tomada');
comprobar($orden->avanzar()==='En cocina','State inicia preparación');
comprobar($orden->avanzar()==='Lista','State marca lista');
try { $orden->avanzar(); throw new RuntimeException('Debió rechazar avanzar'); } catch (DomainException $e) { echo 'OK: State rechaza transición inválida'.PHP_EOL; }
$efectivo=(new CashPaymentFactory(150.0))->createPayment();
comprobar($efectivo->pay(105.0),'Factory Method crea efectivo y acepta monto suficiente');
comprobar(!(new CashPaymentFactory(50.0))->createPayment()->pay(105.0),'Efectivo insuficiente es rechazado');
comprobar((new CashPaymentFactory(105.0))->createPayment()->pay(105.0),'Efectivo exacto es aceptado');
$tarjeta=(new CardPaymentFactory(true,200))->createPayment();
comprobar($tarjeta instanceof CreditCardProxy,'Factory Method crea Proxy de tarjeta');
comprobar($tarjeta->pay(105),'Proxy acepta condiciones válidas');
comprobar(!(new CardPaymentFactory(false,200))->createPayment()->pay(105),'Proxy rechaza tarjeta inactiva');
comprobar(!(new CardPaymentFactory(true,50))->createPayment()->pay(105),'Proxy rechaza saldo insuficiente');
$mesero=new MeseroInvoker();
try { $mesero->enviarOrden(); throw new RuntimeException('Debió exigir comando'); } catch (LogicException $e) { echo 'OK: Command requiere asignación'.PHP_EOL; }
// Integración completa de Command + MariaDB se comprueba desde cocina.php.
