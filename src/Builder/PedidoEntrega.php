<?php
declare(strict_types=1);

final class PedidoEntrega {
    public function __construct(
        private string $destinatario,
        private string $telefono,
        private string $domicilio,
        private string $referencias
    ) {}

    public function destinatario(): string {
        return $this->destinatario;
    }

    public function telefono(): string {
        return $this->telefono;
    }

    public function domicilio(): string {
        return $this->domicilio;
    }

    public function referencias(): string {
        return $this->referencias;
    }
}
