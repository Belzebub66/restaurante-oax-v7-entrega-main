<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/TemplateMethod/TicketCliente.php';
require_once __DIR__ . '/../src/TemplateMethod/TicketCocina.php';
require_once __DIR__ . '/../src/Adapter/TicketPdfAdapter.php';

function verificarPdf(bool $condicion, string $descripcion): void {
    if (!$condicion) {
        throw new RuntimeException('Falló ' . $descripcion);
    }
    echo 'OK ' . $descripcion . PHP_EOL;
}

$comanda = [
    'id_comanda'=>27,'fecha'=>'2026-11-24 10:30:00','estado'=>'Lista',
    'total'=>50.00,'subtotal'=>50.00,'descuento'=>0.00,
];
$lineas = [
    ['descripcion'=>'Café de olla (especial)', 'cantidad'=>1, 'subtotal'=>50.00],
];
$pdfCliente = (new TicketPdfAdapter(new TicketCliente([
    'metodo'=>'efectivo','importe'=>50.00,'efectivo_recibido'=>60.00,
    'cambio'=>10.00,'fecha'=>'2026-11-24 10:35:00','empleado_nombre'=>'José',
])))->generar($comanda, $lineas);

verificarPdf(str_starts_with($pdfCliente, '%PDF-1.4'), 'genera un archivo PDF válido');
verificarPdf(str_contains($pdfCliente, '/BaseFont /Courier'), 'incluye una fuente para el ticket');
verificarPdf(str_contains($pdfCliente, 'TICKET CLIENTE'), 'adapta el ticket de cliente');
verificarPdf(
    str_contains($pdfCliente, "Caf\xE9") && str_contains($pdfCliente, "Jos\xE9")
        && str_contains($pdfCliente, '\\(especial\\)'),
    'conserva acentos y escapa caracteres especiales'
);
verificarPdf(str_contains($pdfCliente, '%%EOF'), 'cierra correctamente el documento');
preg_match('/startxref\n(\d+)\n%%EOF/', $pdfCliente, $xref);
verificarPdf(
    isset($xref[1]) && substr($pdfCliente, (int)$xref[1], 4) === 'xref',
    'los offsets de la tabla de referencias son correctos'
);

$lineasLargas = [];
for ($i = 0; $i < 70; $i++) {
    $lineasLargas[] = [
        'descripcion'=>'Producto con descripción larga número ' . $i,
        'cantidad'=>1,'subtotal'=>1.00,
    ];
}
$pdfCocina = (new TicketPdfAdapter(new TicketCocina()))->generar($comanda, $lineasLargas);
preg_match('/\/Type \/Pages \/Kids \[(.*?)\] \/Count (\d+) >>/', $pdfCocina, $coincidencias);
verificarPdf(
    str_contains($pdfCocina, 'ORDEN PARA COCINA')
        && isset($coincidencias[2])
        && (int)$coincidencias[2] > 1,
    'adapta órdenes de cocina y pagina tickets largos'
);
