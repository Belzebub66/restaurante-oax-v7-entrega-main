<?php
declare(strict_types=1);
require_once __DIR__ . '/IOrderState.php';
final class ListaState implements IOrderState {
    public function nombre(): string { return 'Lista'; }
    public function siguiente(): ?IOrderState { return null; }
}
