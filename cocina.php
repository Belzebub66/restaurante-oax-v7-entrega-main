<?php
require_once __DIR__ . '/bootstrap.php';
exigirRol('empleado');
require_once __DIR__ . '/repositories/ComandaRepository.php';
require_once __DIR__ . '/includes/status.php';
$pagina = 'cocina'; $flash = tomarMensaje(); $comandas = []; $error = null;
try { $comandas = (new ComandaRepository(conexion()))->recientes(); }
catch (Throwable $e) { error_log($e->getMessage()); $error = 'No fue posible consultar las comandas.'; }
$recibidas = array_values(array_filter($comandas, fn($c) => $c['estado'] === 'Tomada'));
$preparando = array_values(array_filter($comandas, fn($c) => $c['estado'] === 'En cocina'));
$listas = array_values(array_filter($comandas, fn($c) => $c['estado'] === 'Lista'));
function tarjetaCocina(array $c, string $accion): void { ?>
<article class="orden-card"><div class="orden-cabecera"><strong>Pedido #<?= (int)$c['id_comanda'] ?></strong><span><?= escapar((string)$c['fecha']) ?></span></div><span class="estado <?= estadoClase((string)$c['estado']) ?>"><?= escapar(estadoEtiqueta((string)$c['estado'])) ?></span><p class="orden-importe"><?= dinero((float)$c['total']) ?></p><div class="orden-acciones"><a class="enlace" href="ticket.php?id=<?= (int)$c['id_comanda'] ?>&amp;tipo=cocina">Ver preparación ↗</a><?php if ($accion !== ''): ?><form method="post" action="operaciones.php"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="accion" value="avanzar"><input type="hidden" name="id" value="<?= (int)$c['id_comanda'] ?>"><button class="boton <?= $accion === 'iniciar' ? 'boton-oscuro' : 'boton-naranja' ?>" type="submit"><?= $accion === 'iniciar' ? 'Iniciar preparación' : 'Marcar listo' ?></button></form><?php endif; ?></div></article>
<?php }
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Cocina | Restaurante Oax</title><link rel="stylesheet" href="assets/css/estilos.css"></head><body>
<?php require __DIR__ . '/includes/navigation.php'; ?>
<main class="contenedor pagina-comandas tablero"><div class="cabecera-pagina"><div><span class="sobretitulo">CONTROL DE PREPARACIÓN</span><h1>Cocina</h1><p>Organiza los pedidos por etapa de preparación.</p></div><a class="boton boton-oscuro" href="comandas.php">Ver todos los pedidos</a></div>
<?php if ($flash): ?><div class="aviso <?= ($flash['tipo'] ?? '') === 'error' ? 'aviso-error' : 'aviso-ok' ?>" role="status"><?= escapar($flash['texto']) ?></div><?php endif; ?>
<?php if ($error): ?><div class="aviso aviso-error"><?= escapar($error) ?></div><?php else: ?>
<div class="kanban-cocina">
<section class="kanban-columna"><div class="kanban-titulo"><div><span class="punto-estado punto-recibida"></span><h2>Recibidos</h2></div><strong><?= count($recibidas) ?></strong></div><p class="kanban-ayuda">Pedidos por comenzar</p><div class="kanban-items"><?php if (!$recibidas): ?><div class="kanban-vacio">No hay pedidos en espera.</div><?php endif; ?><?php foreach ($recibidas as $c) tarjetaCocina($c, 'iniciar'); ?></div></section>
<section class="kanban-columna"><div class="kanban-titulo"><div><span class="punto-estado punto-preparando"></span><h2>En preparación</h2></div><strong><?= count($preparando) ?></strong></div><p class="kanban-ayuda">Pedidos que se están preparando</p><div class="kanban-items"><?php if (!$preparando): ?><div class="kanban-vacio">No hay preparaciones activas.</div><?php endif; ?><?php foreach ($preparando as $c) tarjetaCocina($c, 'terminar'); ?></div></section>
<section class="kanban-columna"><div class="kanban-titulo"><div><span class="punto-estado punto-lista"></span><h2>Listos</h2></div><strong><?= count($listas) ?></strong></div><p class="kanban-ayuda">Pedidos listos para entregar y cobrar</p><div class="kanban-items"><?php if (!$listas): ?><div class="kanban-vacio">Aún no hay pedidos listos.</div><?php endif; ?><?php foreach ($listas as $c) tarjetaCocina($c, ''); ?></div></section>
</div><?php endif; ?>
</main><?php require __DIR__ . '/includes/footer.php'; ?></body></html>
