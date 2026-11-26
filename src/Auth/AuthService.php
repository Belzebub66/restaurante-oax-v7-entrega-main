<?php
declare(strict_types=1);
require_once __DIR__.'/../../repositories/UsuarioRepository.php';
final class AuthService {
    public function __construct(private UsuarioRepository $usuarios) {}
    public function registrarCliente(string $nombre,string $correo,string $clave): int {
        $nombre=trim($nombre);$correo=strtolower(trim($correo));
        if (strlen($nombre)<2 || strlen($nombre)>100) throw new InvalidArgumentException('Escribe un nombre de 2 a 100 caracteres.');
        if (!filter_var($correo,FILTER_VALIDATE_EMAIL) || strlen($correo)>190) throw new InvalidArgumentException('Correo inválido.');
        if (strlen($clave)<10 || strlen($clave)>200) throw new InvalidArgumentException('La contraseña debe tener entre 10 y 200 caracteres.');
        return $this->usuarios->registrar($nombre,$correo,password_hash($clave,PASSWORD_DEFAULT),'cliente');
    }
    public function verificar(string $correo,string $clave): ?array {
        $usuario=$this->usuarios->porCorreo(strtolower(trim($correo)));
        if (!$usuario || !password_verify($clave,$usuario['password_hash'])) return null;
        unset($usuario['password_hash']);return $usuario;
    }
}
