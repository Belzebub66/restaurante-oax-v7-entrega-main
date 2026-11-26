<?php
require_once __DIR__.'/bootstrap.php';
require_once __DIR__.'/src/Auth/AuthService.php';
if (usuarioActual()) {header('Location: index.php');exit;}
$error='';$nombre='';$correo='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    validarToken();$nombre=trim((string)($_POST['nombre']??''));$correo=trim((string)($_POST['correo']??''));
    $clave=(string)($_POST['clave']??'');$repetir=(string)($_POST['confirmar_clave']??'');
    try {
        if (!hash_equals($clave,$repetir)) throw new InvalidArgumentException('Las contraseñas no coinciden.');
        $repo=new UsuarioRepository(conexion());
        $id=(new AuthService($repo))->registrarCliente($nombre,$correo,$clave);
        iniciarSesionUsuario($id);header('Location: index.php#pedido');exit;
    } catch (InvalidArgumentException $e) {$error=$e->getMessage();}
    catch(PDOException $e) {$error=$e->getCode()==='23000'?'El correo ya está registrado.':'No se pudo crear la cuenta. Comprueba la base de datos.';error_log($e->getMessage());}
    catch(Throwable $e) {$error='No se pudo crear la cuenta.';error_log($e->getMessage());}
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Crear cuenta | Restaurante Oax</title><link rel="stylesheet" href="assets/css/estilos.css"></head><body>
<?php require __DIR__.'/includes/navigation.php'; ?>
<main class="auth-pagina contenedor"><section class="auth-card"><span class="sobretitulo">FORMA PARTE DE OAX</span><h1>Crear cuenta</h1><p>Crea una cuenta para pedir desde el menú y consultar la preparación de tus alimentos. El pago se realiza en caja.</p><?php if($error): ?><div class="aviso aviso-error" role="alert"><?= escapar($error) ?></div><?php endif; ?>
<form method="post" class="auth-form"><input type="hidden" name="csrf" value="<?= token() ?>"><label>Nombre<input name="nombre" required minlength="2" maxlength="100" autocomplete="name" value="<?= escapar($nombre) ?>"></label><label>Correo electrónico<input name="correo" type="email" required maxlength="190" autocomplete="email" value="<?= escapar($correo) ?>"></label><label>Contraseña (mínimo 10 caracteres)<input type="password" name="clave" required minlength="10" maxlength="200" autocomplete="new-password"></label><label>Confirmar contraseña<input type="password" name="confirmar_clave" required minlength="10" maxlength="200" autocomplete="new-password"></label><button class="boton boton-naranja boton-ancho" type="submit">Crear mi cuenta</button></form><p class="auth-pie">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>.</p></section></main>
<?php require __DIR__.'/includes/footer.php'; ?></body></html>
