<?php
declare(strict_types=1);
interface IPayment { public function pay(float $importe): bool; }
