<?php
declare(strict_types=1);
require_once __DIR__ . '/../Proxy/IPayment.php';
abstract class PaymentFactory {
    abstract public function createPayment(): IPayment;
}
