<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Services/Carrito.php';
require_once __DIR__.'/../src/Memento/CarritoCaretaker.php';
$carrito = [['id'=>'tlayuda','extras'=>['quesillo','tasajo'],'cantidad'=>2], ['id'=>'jamaica','extras'=>[],'cantidad'=>1]];
$lineas = Carrito::lineasDe($carrito);
assert(count($lineas)===2);
if (Carrito::totalDe($carrito)!==235.0) throw new RuntimeException('El carrito de mostrador no calcula el total correctamente.');
$sesion=['carrito'=>[], 'historial_carrito'=>[]];
$historial = new CarritoCaretaker($sesion);
$historial->registrar($carrito);
$sesion['carrito'] = [];
$restaurado = $historial->deshacer($sesion['carrito']);
if ($restaurado!==$carrito) throw new RuntimeException('Memento no restaura el carrito de mostrador.');
try { Catalogo::construir('jamaica',['quesillo']); throw new RuntimeException('Se aceptó un extra inválido.'); } catch (InvalidArgumentException $e) { /* correcto */ }

echo "V7: Carrito independiente, precios, Memento y validación de extras correctos.\n";
