<?php
require_once __DIR__ . '/bootstrap.php';
$catalogo = Catalogo::todos();
$usuarioPagina = usuarioActual();
$esPersonal = ($usuarioPagina['rol'] ?? '') === 'empleado';
$flash = tomarMensaje();
$lineas = Carrito::lineas();
$puedeDeshacer = (new CarritoCaretaker($_SESSION))->puedeDeshacer();
require_once __DIR__.'/src/Strategy/Promociones.php';
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Restaurante Oax | Sabor de Oaxaca</title>
<meta name="description" content="Restaurante Oax: antojitos tradicionales, tlayudas, tacos y aguas frescas.">
<link rel="stylesheet" href="assets/css/estilos.css"><script defer src="assets/js/app.js"></script>
</head>
<body>
<?php $pagina = 'menu'; require __DIR__ . '/includes/navigation.php'; ?>
<main>
<section class="hero"><div class="contenedor hero-inner"><div class="hero-copy"><div class="etiqueta-clara">EL SABOR DE NUESTRA TIERRA</div><h1>Tradición que<br><em>se disfruta.</em></h1><p>Elige tus antojitos favoritos y pide para recoger en el local o recibir a domicilio.</p><div class="hero-acciones"><a class="boton boton-crema" href="#menu">Explorar el menú <span aria-hidden="true">↗</span></a><?php if ($esPersonal): ?><a class="boton boton-borde" href="comandas.php">Ver comandas</a><?php else: ?><a class="boton boton-borde" href="#pedido">Ver mi pedido</a><?php endif; ?></div><div class="hero-chips"><span>✦ Hecho con sabor</span><span>✦ A tu manera</span></div></div><div class="hero-art" aria-hidden="true"><div class="art-circulo"><span class="art-platillo">🫓</span><span class="art-pequeno">🌶️</span></div><div class="art-papel">DESDE OAXACA<br><strong>CON SABOR</strong></div></div></div></section>
<section id="menu" class="seccion contenedor"><div class="seccion-titulo"><div><span class="sobretitulo">NUESTROS FAVORITOS</span><h2>Elige algo delicioso</h2><p>Elige tus favoritos y agrega los ingredientes que más te gusten.</p></div><div class="filtros"><button type="button" class="filtro activo" data-filtro="Todos">Todos</button><button type="button" class="filtro" data-filtro="Antojitos">Antojitos</button><button type="button" class="filtro" data-filtro="Bebidas">Bebidas</button><button type="button" class="filtro" data-filtro="Combos">Combos</button></div></div>
<?php if ($flash): ?><div class="aviso <?= $flash['tipo']==='error'?'aviso-error':'aviso-ok' ?>" role="status"><?= escapar($flash['texto']) ?></div><?php endif; ?>
<div class="productos">
<?php foreach ($catalogo as $id=>$item): ?>
<article class="producto" data-categoria="<?= escapar($item['categoria']) ?>">
<div class="producto-visual visual-<?= escapar($id) ?>"><span class="producto-emoji" aria-hidden="true"><?= $item['emoji'] ?></span><span class="producto-categoria"><?= escapar($item['categoria']) ?></span></div>
<div class="producto-cuerpo"><div class="producto-encabezado"><h3><?= escapar($item['nombre']) ?></h3><span class="precio"><?= dinero((float)$item['precio']) ?></span></div><p><?= escapar($item['descripcion']) ?></p>
<?php if (!$esPersonal): ?><form action="acciones.php" method="post" class="form-producto" data-precio="<?= (float)$item['precio'] ?>">
<input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="accion" value="agregar"><input type="hidden" name="producto" value="<?= escapar($id) ?>">
<?php if ($item['extras']): ?><div class="extras-titulo">Personalízalo</div><div class="extras">
<?php foreach ($item['extras'] as $extra): ?><label class="extra"><input type="checkbox" name="extras[]" value="<?= escapar($extra) ?>" data-coste="<?= $extra==='quesillo'?'15':'25' ?>"><span><?= $extra==='quesillo'?'Quesillo':'Tasajo' ?></span><small>+<?= $extra==='quesillo'?'$15':'$25' ?></small></label><?php endforeach; ?>
</div><?php endif; ?>
<div class="producto-pie"><label class="cantidad-wrap">Cant. <input type="number" name="cantidad" min="1" max="20" value="1" required aria-label="Cantidad"></label><button class="boton boton-oscuro" type="submit">Agregar <span class="estimado"><?= dinero((float)$item['precio']) ?></span></button></div>
</form><?php endif; ?></div></article>
<?php endforeach; ?>
</div></section>
<?php if (!$esPersonal): ?><section id="pedido" class="pedido-seccion"><div class="contenedor pedido-grid"><div class="pedido-intro"><span class="sobretitulo">ANTES DE ENVIAR A COCINA</span><h2>Mi pedido,<br><em>a mi gusto.</em></h2><p>Revisa tus productos y elige recogerlos en el local o recibirlos a domicilio. Los pedidos de entrega quedarán disponibles para asignarse a un repartidor.</p><div class="nota"><strong>¿Qué sigue?</strong><span>Sigue la preparación en Mis comandas. El pago continúa registrándose con el personal de caja cuando el pedido esté listo.</span><a class="enlace" href="mis-comandas.php">Consultar mis comandas ↗</a></div></div><div class="ticket"><div class="ticket-top"><span>RESTAURANTE OAX</span><span>MI PEDIDO</span></div>
<?php if (!$lineas): ?><div class="ticket-vacio"><div class="vacio-icono">🧾</div><h3>Aún no agregas productos</h3><p>Selecciona algo del menú para empezar.</p><a href="#menu" class="enlace">Ver menú ↗</a><?php if($puedeDeshacer): ?><form action="acciones.php" method="post"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="accion" value="deshacer"><button type="submit" class="boton boton-oscuro">↶ Deshacer último cambio</button></form><?php endif; ?></div><?php else: ?>
<?php foreach ($lineas as $linea): ?><div class="ticket-linea"><div><strong><?= escapar($linea['descripcion']) ?></strong><small><?= (int)$linea['cantidad'] ?> × <?= dinero((float)$linea['unitario']) ?></small></div><div class="ticket-linea-derecha"><b><?= dinero((float)$linea['subtotal']) ?></b><form action="acciones.php" method="post"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="accion" value="quitar"><input type="hidden" name="index" value="<?= (int)$linea['index'] ?>"><button class="eliminar" aria-label="Quitar <?= escapar($linea['descripcion']) ?>" type="submit">Quitar</button></form></div></div><?php endforeach; ?>
<div class="ticket-total"><span>Subtotal</span><strong><?= dinero(Carrito::total()) ?></strong></div>
<form action="acciones.php" method="post" class="form-confirmacion" data-subtotal="<?= Carrito::total() ?>">
<input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="accion" value="confirmar">
<label for="tipo_pedido">¿Cómo quieres recibir tu pedido?</label>
<select id="tipo_pedido" name="tipo_pedido"><option value="local">Lo recojo en el restaurante</option><option value="domicilio">Entrega a domicilio</option></select>
<fieldset class="datos-entrega" data-datos-entrega hidden disabled><legend>Datos para la entrega</legend>
<label for="destinatario">Nombre de quien recibe</label><input id="destinatario" name="destinatario" type="text" minlength="2" maxlength="100" autocomplete="name" required>
<label for="telefono_entrega">Teléfono de contacto</label><input id="telefono_entrega" name="telefono_entrega" type="tel" minlength="7" maxlength="25" autocomplete="tel" pattern="[+]?[0-9][0-9 ().-]{5,24}" placeholder="Ej. 951 123 4567" required>
<label for="domicilio">Domicilio de entrega</label><textarea id="domicilio" name="domicilio" minlength="8" maxlength="255" autocomplete="street-address" rows="2" required></textarea>
<label for="referencias_entrega">Indicaciones adicionales (opcional)</label><textarea id="referencias_entrega" name="referencias_entrega" maxlength="500" rows="2" data-opcional="true"></textarea>
</fieldset>
<label for="promocion">¿Tienes una promoción?</label>
<select id="promocion" name="promocion">
<?php foreach(Promociones::opciones() as $clave=>$nombre): ?><option value="<?= escapar($clave) ?>"><?= escapar($nombre) ?></option><?php endforeach; ?>
</select>
<p class="resumen-promocion" aria-live="polite">Descuento: $0.00 MXN · Total: <?= dinero(Carrito::total()) ?></p>
<?php if (!$usuarioPagina): ?><p class="auth-nota">Para confirmar, <a href="login.php">inicia sesión</a> o <a href="registro.php">crea una cuenta</a>.</p><?php endif; ?>
<button class="boton boton-naranja boton-ancho" type="submit"><?= $usuarioPagina ? 'Enviar pedido a cocina ↗' : 'Ingresar para pedir ↗' ?></button></form><?php if($puedeDeshacer): ?><form action="acciones.php" method="post"><input type="hidden" name="csrf" value="<?= token() ?>"><input type="hidden" name="accion" value="deshacer"><button class="boton boton-oscuro" type="submit">↶ Deshacer último cambio</button></form><?php endif; ?>
<p class="ticket-ayuda">El descuento se aplicará al confirmar el pedido.</p>
<?php endif; ?><div class="ticket-final">HECHO CON ♥ EN OAXACA</div></div></div></section><?php endif; ?>
</main><?php require __DIR__ . '/includes/footer.php'; ?>
</body></html>
