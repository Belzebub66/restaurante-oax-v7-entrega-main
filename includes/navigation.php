<?php
$pagina = $pagina ?? '';
$usuarioNav = usuarioActual();
$contadorCarrito = Carrito::cantidad();
$notificacionesNoLeidas = null;
$errorNotificaciones = false;
if (($usuarioNav['rol'] ?? '') === 'empleado') {
  require_once __DIR__ . '/../repositories/ComandaRepository.php';
  try {
    $notificacionesNoLeidas = (new ComandaRepository(conexion()))->contarNotificacionesNoLeidas((int)$usuarioNav['id_usuario']);
  } catch (Throwable $e) {
    error_log($e->getMessage());
    $errorNotificaciones = true;
  }
}
?>
<header class="cabecera">
  <div class="navegacion contenedor">
    <a class="marca" href="index.php"><span class="marca-icono">✳</span><span>RESTAURANTE <strong>OAX</strong></span></a>
    <nav class="navegacion-enlaces" aria-label="Navegación principal">
      <?php if (!$usuarioNav || $usuarioNav['rol']==='cliente'): ?>
        <a class="<?= $pagina==='menu'?'nav-actual':'' ?>" href="index.php#menu">Menú</a>
        <a href="index.php#pedido">Mi pedido <span class="contador"><?= (int)$contadorCarrito ?></span></a>
        <?php if ($usuarioNav): ?><a class="<?= $pagina==='mis-comandas'?'nav-actual':'' ?>" href="mis-comandas.php">Mis comandas</a><?php endif; ?>
      <?php else: ?>
        <a class="<?= $pagina==='mostrador'?'nav-actual':'' ?>" href="mostrador.php">Nuevo pedido</a>
        <a class="<?= $pagina==='comandas'?'nav-actual':'' ?>" href="comandas.php">Pedidos recibidos</a>
        <a class="<?= $pagina==='cocina'?'nav-actual':'' ?>" href="cocina.php">Cocina</a>
        <a class="<?= $pagina==='caja'?'nav-actual':'' ?>" href="caja.php">Caja</a>
        <a class="<?= $pagina==='notificaciones'?'nav-actual':'' ?>" href="notificaciones.php">Notificaciones<?php if ($notificacionesNoLeidas !== null && $notificacionesNoLeidas > 0): ?> <span class="contador"><?= (int)$notificacionesNoLeidas ?></span><?php endif; ?></a>
      <?php endif; ?>
      <?php /* Si el módulo no está instalado, el aviso se muestra en Notificaciones, no en toda la barra. */ ?>
      <?php if ($usuarioNav): ?>
        <span class="nav-usuario"><?= escapar($usuarioNav['nombre']) ?> · <?= $usuarioNav['rol']==='empleado'?'Personal':'Cliente' ?></span>
        <form action="logout.php" method="post" class="nav-salir"><input type="hidden" name="csrf" value="<?= token() ?>"><button type="submit">Salir</button></form>
      <?php else: ?>
        <a href="login.php">Ingresar</a><a href="registro.php">Crear cuenta</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
