<?php
// Ejecutar exclusivamente desde PHP CLI: php tools/crear_empleado.php
// Nunca poner este archivo en una ruta pública con ejecución web.
declare(strict_types=1);
if (PHP_SAPI!=='cli') {http_response_code(403);exit('Solo línea de comandos.');}
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../repositories/UsuarioRepository.php';
function pedir(string $texto): string {fwrite(STDOUT,$texto);return trim((string)fgets(STDIN));}
$nombre=pedir('Nombre del empleado: ');
$correo=strtolower(pedir('Correo del empleado: '));
$clave=pedir('Contraseña (mínimo 10 caracteres, entrada visible): ');
if (strlen($nombre)<2 || strlen($nombre)>100 || !filter_var($correo,FILTER_VALIDATE_EMAIL) || strlen($clave)<10 || strlen($clave)>200) {
    fwrite(STDERR,"Datos inválidos. Revisa nombre, correo o contraseña.
");exit(1);
}
try {
    $id=(new UsuarioRepository(conexion()))->registrar($nombre,$correo,password_hash($clave,PASSWORD_DEFAULT),'empleado');
    fwrite(STDOUT,"Empleado creado correctamente con ID {$id}.
");
} catch(Throwable $e) {fwrite(STDERR,"No se creó la cuenta. Verifica la migración y que el correo no exista.
");exit(1);}
