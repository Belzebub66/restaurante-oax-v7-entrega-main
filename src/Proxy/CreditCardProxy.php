<?php
declare(strict_types=1);
require_once __DIR__ . '/IPayment.php';
require_once __DIR__ . '/RealPayment.php';
final class CreditCardProxy implements IPayment {
    public function __construct(
        private IPayment $realPayment,
        private bool $activa,
        private float $creditoDisponible
    ) {}
    public function pay(float $importe): bool {
        if (!$this->activa || $importe <= 0 || !is_finite($importe) || $this->creditoDisponible < $importe) {
            return false;
        }
        return $this->realPayment->pay($importe);
    }
}
