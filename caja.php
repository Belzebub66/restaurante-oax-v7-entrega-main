<?php
require_once __DIR__ . '/bootstrap.php';
exigirRol('empleado');
require_once __DIR__ . '/repositories/ComandaRepository.php';
require_once __DIR__ . '/includes/status.php';
$pagina = 'caja'; $flash = tomarMensaje(); $comandas = []; $pagos = []; $pagadas = []; $error = null;
try { $repo = new ComandaRepository(conexion()); $comandas = $repo->recientes(); $pagos = $repo->pagos(); $pagadas = $repo->comandasPagadas(array_column($comandas, 'id_comanda')); }
catch (Throwable $e) { error_log($e->getMessage()); $error = 'No fue posible cargar los cobros. Comprueba la conexión con la base de datos.'; }
$cobradas = $pagadas;
$porCobrar = array_values(array_filter($comandas, fn($c) => $c['estado'] === 'Lista' && !isset($cobradas[$c['id_comanda']])));
$enPreparacion = count(array_filter($comandas, fn($c) => $c['estado'] !== 'Lista' && !isset($cobradas[$c['id_comanda']])));
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Caja | Restaurante Oax</title><link rel="stylesheet" href="assets/css/estilos.css"><script src="assets/js/caja.js" defer></script></head><body>
<?php require __DIR__ . '/includes/navigation.php'; ?>
<main class="contenedor pagina-comandas tablero"><div class="cabecera-pagina"><div><span class="sobretitulo">PUNTO DE COBRO</span><h1>Caja</h1><p>Cobra los pedidos listos para entregar, registra el efectivo recibido y consulta el historial de pagos.</p></div><a class="boton boton-oscuro" href="cocina.php">Consultar cocina</a></div>
<div class="panel-resumen panel-resumen-dos"><div class="resumen-tarjeta"><span>Por cobrar</span><strong><?= $error ? '—' : count($porCobrar) ?></strong><small>Listos para cobrar</small></div><div class="resumen-tarjeta"><span>En preparación</span><strong><?= $error ? '—' : $enPreparacion ?></strong><small>Disponibles cuando estén listos</small></div></div>
<?php if ($flash): ?><div class="aviso <?= ($flash['tipo'] ?? '') === 'error' ? 'aviso-error' : 'aviso-ok' ?>" role="status"><?= escapar($flash['texto']) ?></div><?php endif; ?>
<?php if ($error): ?><div class="aviso aviso-error"><?= escapar($error) ?></div><?php else: ?>
<section class="seccion-tablero"><div class="fila-titulo"><h2>Pedidos pendientes de cobro</h2><span><?= count($porCobrar) ?> disponibles</span></div>
<?php if (!$porCobrar): ?><div class="panel-vacio"><h3>Todo al día</h3><p>No hay pedidos listos pendientes de cobro.</p></div><?php else: ?>
<div class="cobros-grid">
<?php foreach ($porCobrar as $c): ?><article class="cobro-card"><div class="cobro-cabecera"><div><span class="sobretitulo">PEDIDO</span><h3>#<?= (int)$c['id_comanda'] ?></h3></div><span class="estado estado-lista">Lista para cobrar</span></div><p class="cobro-total"><?= dinero((float)$c['total']) ?></p><p class="cobro-cliente"><strong>Cliente:</strong> <?= escapar((string)$c['cliente_nombre']) ?></p><a class="enlace" href="ticket.php?id=<?= (int)$c['id_comanda'] ?>&amp;tipo=cocina">Ver orden del pedido ↗</a>
<form action="operaciones.php" method="post" class="form-cobro" data-total="<?= htmlspecialchars((string)$c['total'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="accion" value="cobrar"><input type="hidden" name="id" value="<?= (int)$c['id_comanda'] ?>">
<label>Método de pago<select name="metodo" required><option value="efectivo">Efectivo</option><option value="tarjeta">Tarjeta (prueba)</option></select></label>
<label data-efectivo>Efectivo recibido<input type="number" name="efectivo_recibido" min="0" max="1000000" step="0.01" placeholder="Ingresa el importe entregado" required></label>
<div class="vista-cambio" data-cambio aria-live="polite">Escribe el efectivo recibido para calcular el cambio.</div>
<div class="ayuda-pago" data-tarjeta hidden>Tarjeta de prueba: configura su estado y crédito para realizar la validación.</div>
<label data-tarjeta hidden><span class="check-fila"><input type="checkbox" name="activa" value="1" checked disabled> Tarjeta habilitada</span></label>
<label data-tarjeta hidden>Crédito de prueba<input type="number" name="credito" min="0" max="1000000" step="0.01" value="1000" disabled></label>
<button class="boton boton-naranja boton-ancho" type="submit">Confirmar cobro</button></form></article><?php endforeach; ?>
</div><?php endif; ?></section>
<section class="seccion-tablero"><div class="fila-titulo"><h2>Últimos cobros</h2><p class="cobros-aclaracion">En pagos con tarjeta el importe es exacto: no se recibe efectivo ni se entrega cambio. «Sin registro» indica datos que no se conservaron en cobros antiguos.</p><span><?= count($pagos) ?> registros</span></div><?php if (!$pagos): ?><div class="panel-vacio">Aún no se han registrado cobros.</div><?php else: ?><div class="tabla-scroll"><table class="tabla"><thead><tr><th>Pedido</th><th>Cliente</th><th>Cobró</th><th>Método</th><th>Total</th><th>Efectivo recibido</th><th>Cambio en efectivo</th><th>Fecha</th></tr></thead><tbody><?php foreach ($pagos as $pago): ?><tr><td><strong>#<?= (int)$pago['id_comanda'] ?></strong></td><td><?= escapar((string)$pago['cliente_nombre']) ?></td><td><?= escapar((string)$pago['empleado_nombre']) ?></td><td><?= escapar($pago['metodo'] === 'tarjeta' ? 'Tarjeta' : 'Efectivo') ?></td><td><?= dinero((float)$pago['importe']) ?></td><td><?= $pago['metodo'] !== 'efectivo' ? 'No aplica' : ($pago['efectivo_recibido'] !== null ? dinero((float)$pago['efectivo_recibido']) : 'Sin registro') ?></td><td><?= $pago['metodo'] !== 'efectivo' ? 'No aplica' : ($pago['cambio'] !== null ? dinero((float)$pago['cambio']) : 'Sin registro') ?></td><td><?= escapar((string)$pago['fecha']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php endif; ?>
</main><?php require __DIR__ . '/includes/footer.php'; ?></body></html>
