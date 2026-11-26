<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Services/Catalogo.php';
require_once __DIR__.'/../src/TemplateMethod/TicketCliente.php';
if (count(Catalogo::todos()) !== 11) throw new RuntimeException('El menú no tiene 11 productos.');
foreach (Catalogo::todos() as $id => $item) {
    $p = Catalogo::construir($id, []);
    if (abs($p->getCost() - $item['precio']) > 0.001) throw new RuntimeException('Precio equivocado: '.$id);
}
$comanda=['id_comanda'=>5,'fecha'=>'2026-11-12 13:24:33','total'=>75,'subtotal'=>75,'descuento'=>0];
$lineas=[['descripcion'=>'Agua de horchata','cantidad'=>3,'subtotal'=>75]];
$pago=['metodo'=>'efectivo','importe'=>75,'efectivo_recibido'=>100,'cambio'=>25,'fecha'=>'2026-11-12 13:29:00'];
$t=(new TicketCliente($pago))->generar($comanda,$lineas);
foreach (['Forma de pago: Efectivo','Recibido: $100.00','Cambio: $25.00'] as $cadena) if (!str_contains($t,$cadena)) throw new RuntimeException($cadena);
if (str_contains($t,'demostración') || str_contains($t,'no bancarios')) throw new RuntimeException('Leyenda presente.');
$t=(new TicketCliente(['metodo'=>'tarjeta','importe'=>75,'efectivo_recibido'=>null,'cambio'=>null,'fecha'=>'2026-11-12 13:29:00']))->generar($comanda,$lineas);
if (!str_contains($t,'Forma de pago: Tarjeta') || str_contains($t,'Cambio:')) throw new RuntimeException('Formato tarjeta inválido');
echo "V4: Catálogo de 11 productos y tickets correctos.\n";
