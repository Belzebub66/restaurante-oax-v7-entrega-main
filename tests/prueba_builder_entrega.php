<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Builder/PedidoEntregaBuilder.php';

function verificarBuilder(bool $condicion, string $descripcion): void {
    if (!$condicion) {
        throw new RuntimeException('Falló ' . $descripcion);
    }
    echo 'OK ' . $descripcion . PHP_EOL;
}

$entrega = (new PedidoEntregaBuilder())
    ->conDestinatario(' María López ')
    ->conTelefono('+52 951 123 4567')
    ->conDomicilio(' Av. Oaxaca 123, Centro ')
    ->conReferencias('Timbre azul, casa junto al parque')
    ->construir();

verificarBuilder($entrega->destinatario() === 'María López', 'normaliza el nombre');
verificarBuilder($entrega->telefono() === '+52 951 123 4567', 'conserva el teléfono de contacto');
verificarBuilder($entrega->domicilio() === 'Av. Oaxaca 123, Centro', 'normaliza el domicilio');
verificarBuilder(
    $entrega->referencias() === 'Timbre azul, casa junto al parque',
    'incluye indicaciones de entrega'
);

$sinReferencias = (new PedidoEntregaBuilder())
    ->conDestinatario('Ana Ruiz')
    ->conTelefono('9511234567')
    ->conDomicilio('Calle Reforma 25, Centro')
    ->construir();
verificarBuilder($sinReferencias->referencias() === '', 'permite omitir indicaciones');

$casosInvalidos = [
    (new PedidoEntregaBuilder())->conTelefono('9511234567')->conDomicilio('Calle Reforma 25'),
    (new PedidoEntregaBuilder())->conDestinatario('Ana Ruiz')->conDomicilio('Calle Reforma 25'),
    (new PedidoEntregaBuilder())->conDestinatario('Ana Ruiz')->conTelefono('123')->conDomicilio('Calle Reforma 25'),
    (new PedidoEntregaBuilder())->conDestinatario('Ana Ruiz')->conTelefono('9511234567')->conDomicilio('Calle'),
];
foreach ($casosInvalidos as $builder) {
    try {
        $builder->construir();
        throw new RuntimeException('Se construyó una entrega con datos inválidos.');
    } catch (InvalidArgumentException $e) {
        verificarBuilder(true, 'rechaza datos de entrega incompletos o inválidos');
    }
}
