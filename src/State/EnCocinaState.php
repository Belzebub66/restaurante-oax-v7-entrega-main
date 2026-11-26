<?php
declare(strict_types=1);
require_once __DIR__ . '/IOrderState.php';
require_once __DIR__ . '/ListaState.php';
final class EnCocinaState implements IOrderState {
    public function nombre(): string { return 'En cocina'; }
    public function siguiente(): ?IOrderState { return new ListaState(); }
}
