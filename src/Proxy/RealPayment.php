<?php
declare(strict_types=1);
require_once __DIR__ . '/IPayment.php';
final class RealPayment implements IPayment {
    public function pay(float $importe): bool {
        // Simulación local: NO realiza operaciones bancarias ni valida tarjetas reales.
        return $importe > 0 && is_finite($importe);
    }
}
