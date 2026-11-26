<?php
require_once __DIR__.'/bootstrap.php';
require_once __DIR__.'/src/Auth/AuthService.php';
if (usuarioActual()) {header('Location: '.(esEmpleado()?'comandas.php':'mis-comandas.php'));exit;}
$error='';$correo='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    validarToken();$correo=trim((string)($_POST['correo']??''));$clave=(string)($_POST['clave']??'');
    $bloqueo=(int)($_SESSION['login_bloqueo']??0);
    if ($bloqueo>time()) {$error='Demasiados intentos. Intenta nuevamente en unos minutos.';}
    else {
        try {
            $auth=new AuthService(new UsuarioRepository(conexion()));
            $u=$auth->verificar($correo,$clave);
            if (!$u) {
                $intentos=(int)($_SESSION['login_intentos']??0)+1;$_SESSION['login_intentos']=$intentos;
                if ($intentos>=5) {$_SESSION['login_bloqueo']=time()+300;$_SESSION['login_intentos']=0;}
                $error='Correo o contraseña incorrectos.';
            } else {
                unset($_SESSION['login_intentos'],$_SESSION['login_bloqueo']);
                iniciarSesionUsuario((int)$u['id_usuario']);
                // Al cambiar de usuario no se comparte historial de otros usuarios.
                unset($_SESSION['historial_carrito']);
                header('Location: '.($u['rol']==='empleado'?'comandas.php':'index.php#pedido'));exit;
            }
        } catch(Throwable $e) {error_log($e->getMessage());$error='No se pudo iniciar sesión. Comprueba la base de datos.';}
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ingresar | Restaurante Oax</title><link rel="stylesheet" href="assets/css/estilos.css"></head><body>
<?php require __DIR__.'/includes/navigation.php'; ?>
<main class="auth-pagina contenedor"><section class="auth-card"><span class="sobretitulo">BIENVENIDO</span><h1>Iniciar sesión</h1><p>Como cliente, consulta tus pedidos para consumir en el local. Si trabajas aquí, ingresa para atender comandas, cocina y caja.</p><?php if($error): ?><div class="aviso aviso-error" role="alert"><?= escapar($error) ?></div><?php endif; ?>
<form method="post" class="auth-form"><input type="hidden" name="csrf" value="<?= token() ?>"><label>Correo electrónico<input type="email" name="correo" required autocomplete="username" maxlength="190" value="<?= escapar($correo) ?>"></label><label>Contraseña<input type="password" name="clave" required autocomplete="current-password"></label><button class="boton boton-naranja boton-ancho" type="submit">Ingresar</button></form>
<p class="auth-pie">¿Aún no tienes cuenta? <a href="registro.php">Regístrate como cliente</a>.</p></section></main>
<?php require __DIR__.'/includes/footer.php'; ?></body></html>
