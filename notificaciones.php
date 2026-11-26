<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
$empleado = exigirRol('empleado');
require_once __DIR__ . '/repositories/ComandaRepository.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        validarToken();
        if ((string)($_POST['accion'] ?? '') !== 'marcar_leidas') {
            throw new InvalidArgumentException('Acción desconocida.');
        }
        (new ComandaRepository(conexion()))->marcarNotificacionesComoLeidas((int)$empleado['id_usuario']);
        mensaje('Notificaciones marcadas como leídas.', 'ok');
        header('Location: notificaciones.php');
        exit;
    } catch (Throwable $e) {
        error_log($e->getMessage());
        mensaje('No se pudieron actualizar las notificaciones.', 'error');
        header('Location: notificaciones.php');
        exit;
    }
}

$error = null;
$notificaciones = [];
$noLeidas = 0;
$flash = tomarMensaje();
try {
    $repo = new ComandaRepository(conexion());
    $notificaciones = $repo->notificacionesDelEmpleado((int)$empleado['id_usuario']);
    $noLeidas = $repo->contarNotificacionesNoLeidas((int)$empleado['id_usuario']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = 'No fue posible consultar las notificaciones. Comprueba la conexión y ejecuta la migración del patrón Observer.';
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Notificaciones | Restaurante Oax</title><link rel="stylesheet" href="assets/css/estilos.css"></head><body>
<?php $pagina = 'notificaciones'; require __DIR__ . '/includes/navigation.php'; ?>
<main class="contenedor pagina-comandas tablero">
  <div class="cabecera-pagina"><div><span class="sobretitulo">AVISOS DEL RESTAURANTE</span><h1>Notificaciones</h1><p>Los avisos se envían automáticamente cuando un pedido termina de prepararse.</p></div><a class="boton boton-oscuro" href="cocina.php">Ir a cocina</a></div>
  <?php if ($flash): ?><div class="aviso <?= ($flash['tipo'] ?? '') === 'error' ? 'aviso-error' : 'aviso-ok' ?>" role="status"><?= escapar($flash['texto']) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="aviso aviso-error" role="alert"><?= escapar($error) ?></div>
  <?php elseif (!$notificaciones): ?><div class="panel-vacio"><h2>No hay notificaciones</h2><p>Cuando un pedido pase de cocina a listo, aparecerá aquí.</p></div>
  <?php else: ?>
    <?php if ($noLeidas > 0): ?><form method="post" class="acciones-seccion"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="accion" value="marcar_leidas"><button class="boton boton-oscuro" type="submit">Marcar todas como leídas</button></form><?php endif; ?>
    <section class="seccion-tablero"><div class="fila-titulo"><h2>Actividad reciente</h2><span><?= count($notificaciones) ?> avisos</span></div><div class="cobros-grid">
      <?php foreach ($notificaciones as $notificacion): ?><article class="cobro-card"><div class="cobro-cabecera"><div><span class="sobretitulo">PEDIDO #<?= (int)$notificacion['id_comanda'] ?></span><h3><?= escapar((string)$notificacion['mensaje']) ?></h3></div><span class="estado <?= (int)$notificacion['leida'] === 1 ? 'estado-lista' : 'estado-recibida' ?>"><?= (int)$notificacion['leida'] === 1 ? 'Leída' : 'Nueva' ?></span></div><p><?= escapar((string)$notificacion['fecha']) ?></p><a class="enlace" href="cocina.php">Ver pedidos listos ↗</a></article><?php endforeach; ?>
    </div></section>
  <?php endif; ?>
</main><?php require __DIR__ . '/includes/footer.php'; ?></body></html>
