<?php
require_once __DIR__ . '/bootstrap.php';
exigirRol('empleado');
require_once __DIR__ . '/repositories/ComandaRepository.php';
require_once __DIR__ . '/includes/status.php';
$pagina = 'comandas';
$flash = tomarMensaje();
$comandas = []; $pagadas = []; $error = null;
try {
    $repo = new ComandaRepository(conexion());
    $comandas = $repo->recientes();
    $pagadas = $repo->comandasPagadas(array_column($comandas, 'id_comanda'));
}
catch (Throwable $e) { error_log($e->getMessage()); $error = 'No fue posible consultar los pedidos. Si ya puedes iniciar sesión, verifica que las tablas entregas y notificaciones estén instaladas; consulta INSTRUCCIONES_REPARACION.txt.'; }
$recibidas = count(array_filter($comandas, fn($c) => $c['estado'] === 'Tomada'));
$preparando = count(array_filter($comandas, fn($c) => $c['estado'] === 'En cocina'));
$listas = count(array_filter($comandas, fn($c) => $c['estado'] === 'Lista'));
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pedidos recibidos | Restaurante Oax</title><link rel="stylesheet" href="assets/css/estilos.css"></head><body>
<?php require __DIR__ . '/includes/navigation.php'; ?>
<main class="contenedor pagina-comandas tablero">
  <div class="cabecera-pagina"><div><span class="sobretitulo">SEGUIMIENTO DE PEDIDOS</span><h1>Pedidos recibidos</h1><p>Consulta los pedidos para consumir en el local, su preparación y los pagos registrados.</p></div><a class="boton boton-naranja" href="mostrador.php">Nuevo pedido de mostrador</a></div>
  <div class="panel-resumen">
    <a href="#lista-comandas" class="resumen-tarjeta"><span>Recibidos</span><strong><?= $error ? '—' : $recibidas ?></strong><small>Por iniciar</small></a>
    <a href="cocina.php" class="resumen-tarjeta"><span>En preparación</span><strong><?= $error ? '—' : $preparando ?></strong><small>Ver cocina ↗</small></a>
    <a href="#lista-comandas" class="resumen-tarjeta"><span>Listos</span><strong><?= $error ? '—' : $listas ?></strong><small>Preparación finalizada</small></a>
  </div>
  <?php if ($flash): ?><div class="aviso <?= ($flash['tipo'] ?? '') === 'error' ? 'aviso-error' : 'aviso-ok' ?>" role="status"><?= escapar($flash['texto']) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="aviso aviso-error" role="alert"><?= escapar($error) ?></div>
  <?php elseif (!$comandas): ?><div class="panel-vacio"><h2>Todavía no hay pedidos registrados</h2><p>Los pedidos enviados desde el menú aparecerán aquí.</p><a class="boton boton-oscuro" href="mostrador.php">Registrar pedido</a></div>
  <?php else: ?>
  <section id="lista-comandas" class="seccion-tablero"><div class="fila-titulo"><h2>Historial reciente</h2><span><?= count($comandas) ?> pedidos</span></div><div class="tabla-scroll"><table class="tabla"><thead><tr><th>Pedido</th><th>Referencia / cliente</th><th>Origen</th><th>Entrega</th><th>Registró</th><th>Fecha</th><th>Preparación</th><th>Pago</th><th>Total</th><th>Documentos</th></tr></thead><tbody>
  <?php foreach ($comandas as $c): ?><tr><td><strong>#<?= (int)$c['id_comanda'] ?></strong></td><td><?= escapar((string)$c['cliente_nombre']) ?></td><td><?= $c['tipo_pedido']==='mostrador' ? 'Mostrador' : ($c['tipo_pedido']==='entrega' ? 'A domicilio' : 'Recoger en restaurante') ?></td><td><?php if($c['tipo_pedido']==='entrega'): ?><strong><?= escapar((string)$c['destinatario']) ?></strong><br><?= escapar((string)$c['telefono_entrega']) ?><br><?= escapar((string)$c['domicilio']) ?><?php if(!empty($c['referencias_entrega'])): ?><br><small><?= escapar((string)$c['referencias_entrega']) ?></small><?php endif; ?><br><span class="estado estado-recibida"><?= escapar((string)$c['estado_entrega']) ?></span><?php else: ?>—<?php endif; ?></td><td><?= escapar((string)($c['empleado_registro_nombre'] ?? '—')) ?></td><td><?= escapar((string)$c['fecha']) ?></td><td><span class="estado <?= estadoClase((string)$c['estado']) ?>"><?= escapar(estadoEtiqueta((string)$c['estado'])) ?></span></td><td><span class="estado <?= isset($pagadas[(int)$c['id_comanda']]) ? 'estado-lista' : 'estado-recibida' ?>"><?= isset($pagadas[(int)$c['id_comanda']]) ? 'Pagado' : 'Sin pagar' ?></span></td><td><strong><?= dinero((float)$c['total']) ?></strong></td><td><div class="acciones-enlaces"><?php if (isset($pagadas[(int)$c['id_comanda']])): ?>
      <a href="ticket.php?id=<?= (int)$c['id_comanda'] ?>&amp;tipo=cliente">Ticket de compra</a>
      <?php else: ?>
      <span class="ticket-pendiente">Ticket pendiente de pago</span>
      <?php endif; ?>
      <a href="ticket.php?id=<?= (int)$c['id_comanda'] ?>&amp;tipo=cocina">Orden de cocina</a></div></td></tr><?php endforeach; ?>
  </tbody></table></div></section>
  <?php endif; ?>
  <div class="acciones-seccion"><a href="cocina.php">Ir a cocina ↗</a><a href="caja.php">Ir a caja ↗</a></div>
</main><?php require __DIR__ . '/includes/footer.php'; ?></body></html>
