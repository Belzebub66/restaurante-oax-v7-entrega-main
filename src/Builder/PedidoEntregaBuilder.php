<?php
declare(strict_types=1);
require_once __DIR__ . '/PedidoEntrega.php';

final class PedidoEntregaBuilder {
    private ?string $destinatario = null;
    private ?string $telefono = null;
    private ?string $domicilio = null;
    private string $referencias = '';

    public function conDestinatario(string $destinatario): self {
        $this->destinatario = trim($destinatario);
        return $this;
    }

    public function conTelefono(string $telefono): self {
        $this->telefono = trim($telefono);
        return $this;
    }

    public function conDomicilio(string $domicilio): self {
        $this->domicilio = trim($domicilio);
        return $this;
    }

    public function conReferencias(string $referencias): self {
        $this->referencias = trim($referencias);
        return $this;
    }

    public function construir(): PedidoEntrega {
        $destinatario = $this->validarTexto($this->destinatario ?? '', 'El nombre de quien recibe', 2, 100);
        $domicilio = $this->validarTexto($this->domicilio ?? '', 'El domicilio', 8, 255);
        $referencias = $this->validarTexto($this->referencias, 'Las indicaciones', 0, 500);
        $telefono = $this->telefono ?? '';
        $digitos = preg_replace('/\D/', '', $telefono);

        if (
            strlen($telefono) > 25
            || !preg_match('/^\+?[0-9][0-9\s().-]*$/D', $telefono)
            || $digitos === null
            || strlen($digitos) < 7
            || strlen($digitos) > 15
        ) {
            throw new InvalidArgumentException('Ingresa un teléfono válido de 7 a 15 dígitos.');
        }

        return new PedidoEntrega($destinatario, $telefono, $domicilio, $referencias);
    }

    private function validarTexto(string $valor, string $campo, int $minimo, int $maximo): string {
        if (preg_match_all('/./us', $valor, $caracteres) === false) {
            throw new InvalidArgumentException($campo . ' contiene texto inválido.');
        }
        $longitud = count($caracteres[0]);
        if (
            $longitud < $minimo
            || $longitud > $maximo
            || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $valor)
        ) {
            throw new InvalidArgumentException($campo . ' debe tener entre ' . $minimo . ' y ' . $maximo . ' caracteres válidos.');
        }
        return $valor;
    }
}
