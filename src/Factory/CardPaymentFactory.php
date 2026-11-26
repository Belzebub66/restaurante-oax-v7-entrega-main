<?php
declare(strict_types=1);
require_once __DIR__ . '/PaymentFactory.php';
require_once __DIR__ . '/../Proxy/CreditCardProxy.php';
final class CardPaymentFactory extends PaymentFactory {
    public function __construct(private bool $activa, private float $creditoDisponible) {}
    public function createPayment(): IPayment {
        return new CreditCardProxy(new RealPayment(), $this->activa, $this->creditoDisponible);
    }
}
