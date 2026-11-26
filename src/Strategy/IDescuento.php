<?php
declare(strict_types=1);
interface IDescuento { public function calcular(float $subtotal): float; public function nombre(): string; }
