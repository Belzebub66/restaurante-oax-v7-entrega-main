<?php
declare(strict_types=1);
require_once __DIR__.'/../../repositories/UsuarioRepository.php';
function usuarioActual(): ?array {
    if (empty($_SESSION['usuario_id'])) return null;
    try {
        $usuario=(new UsuarioRepository(conexion()))->porId((int)$_SESSION['usuario_id']);
        if (!$usuario) {unset($_SESSION['usuario_id']);return null;}
        return $usuario;
    } catch (PDOException $e) {
        error_log($e->getMessage());return null;
    }
}
function esEmpleado(): bool {return (usuarioActual()['rol'] ?? '')==='empleado';}
function exigirRol(string $rol): array {
    $u=usuarioActual();
    if (!$u) {header('Location: login.php');exit;}
    if ($u['rol']!==$rol) {http_response_code(403);exit('No tienes permiso para acceder a esta sección.');}
    return $u;
}
function iniciarSesionUsuario(int $id): void {
    session_regenerate_id(true);
    $_SESSION['usuario_id']=$id;
    $_SESSION['csrf']=bin2hex(random_bytes(32));
    unset($_SESSION['flash']);
}
