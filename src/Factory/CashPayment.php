<?php
declare(strict_types=1);
require_once __DIR__ . '/../Proxy/IPayment.php';
final class CashPayment implements IPayment {
    public function __construct(private float $efectivoRecibido) {}

    public function pay(float $importe): bool {
        return is_finite($importe)
            && $importe > 0
            && is_finite($this->efectivoRecibido)
            && $this->efectivoRecibido >= $importe;
    }
}
