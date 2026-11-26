<?php
declare(strict_types=1);
require_once __DIR__ . '/IOrderState.php';
require_once __DIR__ . '/EnCocinaState.php';
final class TomadaState implements IOrderState {
    public function nombre(): string { return 'Tomada'; }
    public function siguiente(): ?IOrderState { return new EnCocinaState(); }
}
