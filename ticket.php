<?php
require_once __DIR__.'/bootstrap.php';
$usuario = usuarioActual();
if (!$usuario) {header('Location: login.php');exit;}
require_once __DIR__.'/repositories/ComandaRepository.php';
require_once __DIR__.'/src/TemplateMethod/TicketCliente.php';
require_once __DIR__.'/src/TemplateMethod/TicketCocina.php';
$formato = (string)($_GET['formato'] ?? 'html');

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$tipo = (string)($_GET['tipo'] ?? 'cliente');
if (!$id || $id < 1 || !in_array($tipo, ['cliente', 'cocina'], true)) {
    http_response_code(400);
    exit('Documento inválido.');
}
try {
    $repo = new ComandaRepository(conexion());
    $comanda = $repo->buscar($id);
    if (!$comanda) { http_response_code(404); exit('Pedido no encontrado.'); }
    if ($usuario['rol']==='cliente') {
        if ((int)($comanda['id_usuario'] ?? 0)!==(int)$usuario['id_usuario'] || $tipo !== 'cliente') {http_response_code(403);exit('Documento no autorizado.');}
    } elseif ($usuario['rol']!=='empleado') {http_response_code(403);exit('Documento no autorizado.');}

    if ($tipo === 'cliente') {
        $pago = $repo->pagoDeComanda($id);
        if ($pago === null) {
            http_response_code(403);
            exit('El ticket de compra estará disponible después del pago. <a href="' . ($usuario['rol'] === 'empleado' ? 'comandas.php' : 'mis-comandas.php') . '">Volver a pedidos</a>');
        }
        $plantilla = new TicketCliente($pago);
    } else {
        $plantilla = new TicketCocina();
    }
    $lineas = $repo->detalle($id);
    if ($formato === 'pdf') {
        require_once __DIR__.'/src/Adapter/TicketPdfAdapter.php';
        $pdf = (new TicketPdfAdapter($plantilla))->generar($comanda, $lineas);
        $nombre = $tipo === 'cliente' ? 'ticket-cliente-' : 'orden-cocina-';
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.$nombre.$id.'.pdf"');
        header('Content-Length: '.strlen($pdf));
        header('X-Content-Type-Options: nosniff');
        exit($pdf);
    }
    $contenido = $plantilla->generar($comanda, $lineas);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('No se pudo generar el documento.');
}
$esCliente = $tipo === 'cliente';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $esCliente ? 'Ticket de compra' : 'Orden de cocina' ?> #<?= $id ?> | Restaurante Oax</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body class="pagina-documento">
    <header class="cabecera no-imprimir">
        <div class="navegacion contenedor">
            <a class="marca" href="index.php">✳ RESTAURANTE <strong>OAX</strong></a>
            <nav><a href="<?= $usuario['rol'] === 'empleado' ? 'comandas.php' : 'mis-comandas.php' ?>">Volver a pedidos</a></nav>
        </div>
    </header>
    <main class="contenedor zona-documento">
        <div class="documento-intro no-imprimir">
            <div><span class="sobretitulo">PEDIDO #<?= $id ?></span><h1><?= $esCliente ? 'Ticket de compra' : 'Orden para cocina' ?></h1><p><?= $esCliente ? 'Comprobante del pedido y detalle del pago registrado.' : 'Detalle de los productos que se prepararán.' ?></p></div>
            <div class="documento-acciones">
                <a class="boton boton-oscuro" href="<?= $usuario['rol'] === 'empleado' ? 'comandas.php' : 'mis-comandas.php' ?>">Volver a pedidos</a>
                <a class="boton boton-oscuro" href="ticket.php?id=<?= $id ?>&amp;tipo=<?= escapar($tipo) ?>&amp;formato=pdf">Descargar PDF</a>
                <button class="boton boton-naranja" type="button" onclick="window.print()">Imprimir</button>
            </div>
        </div>
        <section class="hoja-documento" aria-label="<?= $esCliente ? 'Ticket de compra' : 'Orden de preparación' ?>">
            <div class="hoja-marca"><span>✳</span> RESTAURANTE OAX</div>
            <pre class="hoja-contenido"><?= escapar($contenido) ?></pre>
        </section>
    </main>
</body>
</html>
