<?php
declare(strict_types=1);
// Memento debe estar cargado ANTES de deserializar objetos de la sesión.
require_once __DIR__ . '/src/Memento/CarritoCaretaker.php';
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
require_once __DIR__ . '/src/Services/Carrito.php';
require_once __DIR__ . '/src/Singleton/AppSettings.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/Auth/Acceso.php';
function escapar(string $valor): string { return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function dinero(float $valor): string { return '$' . number_format($valor, 2) . ' MXN'; }
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
function token(): string { return escapar($_SESSION['csrf']); }
function validarToken(): void {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403); exit('Solicitud no autorizada. Recarga la página.');
    }
}
function mensaje(string $texto, string $tipo='info'): void { $_SESSION['flash']=['texto'=>$texto,'tipo'=>$tipo]; }
function tomarMensaje(): ?array { $v=$_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $v; }
