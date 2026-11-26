<?php
require_once __DIR__.'/bootstrap.php';
require_once __DIR__.'/repositories/ComandaRepository.php';
require_once __DIR__.'/includes/status.php';
$cliente=exigirRol('cliente');$pagina='mis-comandas';$flash=tomarMensaje();$error=null;$comandas=[];$pagadas=[];
try {$repo=new ComandaRepository(conexion());$comandas=$repo->delCliente((int)$cliente['id_usuario']);$pagadas=$repo->comandasPagadas(array_column($comandas,'id_comanda'));}
catch(Throwable $e){error_log($e->getMessage());$error='No se pudieron cargar tus pedidos.';}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Mis comandas | Restaurante Oax</title><link rel="stylesheet" href="assets/css/estilos.css"></head><body>
<?php require __DIR__.'/includes/navigation.php'; ?>
<main class="contenedor pagina-comandas tablero"><div class="cabecera-pagina"><div><span class="sobretitulo">SEGUIMIENTO PERSONAL</span><h1>Mis comandas</h1><p>Sigue la preparación de tus alimentos. Cuando estén listos, paga directamente al personal de caja para obtener tu ticket.</p></div><a class="boton boton-naranja" href="index.php#menu">+ Nuevo pedido</a></div>
<?php if($flash): ?><div class="aviso <?= $flash['tipo']==='error'?'aviso-error':'aviso-ok' ?>"><?= escapar($flash['texto']) ?></div><?php endif; ?>
<?php if($error): ?><div class="aviso aviso-error"><?= escapar($error) ?></div>
<?php elseif(!$comandas): ?><div class="panel-vacio"><h2>Aún no has realizado pedidos</h2><p>Elige tus favoritos en nuestro menú.</p><a href="index.php#menu" class="boton boton-oscuro">Ver menú</a></div>
<?php else: ?><div class="tabla-scroll"><table class="tabla"><thead><tr><th>Pedido</th><th>Fecha</th><th>Modalidad</th><th>Preparación</th><th>Pago</th><th>Total</th><th>Comprobante</th><th>Acción</th></tr></thead><tbody>
<?php foreach($comandas as $c): $id=(int)$c['id_comanda'];$pagada=isset($pagadas[$id]); ?><tr><td><strong>#<?= $id ?></strong><?php if($c['tipo_pedido']==='entrega'): ?><br><small><?= escapar((string)$c['domicilio']) ?></small><?php endif; ?></td><td><?= escapar((string)$c['fecha']) ?></td><td><?= $c['tipo_pedido']==='entrega'?'A domicilio':'Recoger en restaurante' ?><?php if($c['tipo_pedido']==='entrega' && $c['estado_entrega']!==null): ?><br><span class="estado estado-recibida"><?= escapar((string)$c['estado_entrega']) ?></span><?php endif; ?></td><td><span class="estado <?= estadoClase((string)$c['estado']) ?>"><?= escapar(estadoEtiqueta((string)$c['estado'])) ?></span></td><td><span class="estado <?= $pagada?'estado-lista':'estado-recibida' ?>"><?= $pagada?'Pagado':'Pendiente' ?></span></td><td><?= dinero((float)$c['total']) ?></td><td><?php if($pagada): ?><a class="enlace" href="ticket.php?id=<?= $id ?>&amp;tipo=cliente">Ver ticket</a><?php else: ?><span class="ticket-pendiente">Disponible después del pago</span><?php endif; ?></td><td><?php if(in_array($c['tipo_pedido'],['cliente','entrega'],true)): ?><form method="post" action="acciones.php"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="accion" value="duplicar"><input type="hidden" name="id" value="<?= $id ?>"><button class="boton boton-oscuro" type="submit">Pedir lo mismo</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
</main><?php require __DIR__.'/includes/footer.php'; ?></body></html>
