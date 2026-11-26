<?php
declare(strict_types=1);
require_once __DIR__ . '/ICommand.php';
final class MeseroInvoker {
    private ?ICommand $comando = null;
    public function setCommand(ICommand $comando): void { $this->comando = $comando; }
    public function enviarOrden(): string {
        if ($this->comando === null) { throw new LogicException('No se ha asignado un comando.'); }
        return $this->comando->execute();
    }
}
