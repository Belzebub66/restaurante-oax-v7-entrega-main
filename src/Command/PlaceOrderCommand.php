<?php
declare(strict_types=1);
require_once __DIR__ . '/ICommand.php';
require_once __DIR__ . '/CocinaReceiver.php';
final class PlaceOrderCommand implements ICommand {
    public function __construct(private CocinaReceiver $cocina, private int $comandaId) {}
    public function execute(): string { return $this->cocina->preparar($this->comandaId); }
}
