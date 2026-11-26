<?php
declare(strict_types=1);
require_once __DIR__ . '/PaymentFactory.php';
require_once __DIR__ . '/CashPayment.php';
final class CashPaymentFactory extends PaymentFactory {
    public function __construct(private float $efectivoRecibido) {}

    public function createPayment(): IPayment {
        return new CashPayment($this->efectivoRecibido);
    }
}
