<?php
declare(strict_types=1);
final class UsuarioRepository {
    public function __construct(private PDO $pdo) {}
    public function porCorreo(string $correo): ?array {
        $s=$this->pdo->prepare('SELECT id_usuario,nombre,correo,password_hash,rol FROM usuarios WHERE correo = ? LIMIT 1');
        $s->execute([$correo]);return $s->fetch() ?: null;
    }
    public function porId(int $id): ?array {
        $s=$this->pdo->prepare('SELECT id_usuario,nombre,correo,rol FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $s->execute([$id]);return $s->fetch() ?: null;
    }
    public function registrar(string $nombre,string $correo,string $hash,string $rol='cliente'): int {
        if (!in_array($rol,['cliente','empleado'],true)) throw new InvalidArgumentException('Rol inválido.');
        $s=$this->pdo->prepare('INSERT INTO usuarios (nombre,correo,password_hash,rol) VALUES (?,?,?,?)');
        $s->execute([$nombre,$correo,$hash,$rol]);return (int)$this->pdo->lastInsertId();
    }
}
