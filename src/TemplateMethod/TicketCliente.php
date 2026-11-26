<?php
declare(strict_types=1);
require_once __DIR__.'/TicketTemplate.php';
final class TicketCliente extends TicketTemplate {
    public function __construct(private ?array $pago = null) {}

    protected function encabezado(array $c): string {
        return AppSettings::instancia()->restaurante()."\nTICKET CLIENTE\nPedido #".(int)$c['id_comanda']." | ".$c['fecha']."\n------------------------------\n";
    }

    protected function formatearLinea(array $l): string {
        return (int)$l['cantidad'].' x '.$l['descripcion'].'  $'.number_format((float)$l['subtotal'],2);
    }

    protected function datosPago(): string {
        if ($this->pago === null) return ''; // Para pruebas de plantilla aisladas.
        $metodo = $this->pago['metodo'] === 'efectivo' ? 'Efectivo' : 'Tarjeta';
        $texto = "------------------------------\nForma de pago: ".$metodo."\n";
        $texto .= 'Importe pagado: $'.number_format((float)$this->pago['importe'],2)."\n";
        if ($this->pago['metodo'] === 'efectivo') {
            // Las comandas históricas no registraban este dato.
            if ($this->pago['efectivo_recibido'] !== null && $this->pago['cambio'] !== null) {
                $texto .= 'Recibido: $'.number_format((float)$this->pago['efectivo_recibido'],2)."\n";
                $texto .= 'Cambio: $'.number_format((float)$this->pago['cambio'],2)."\n";
            } else {
                $texto .= "Recibido y cambio: sin registro histórico\n";
            }
        }
        $texto .= 'Fecha de cobro: '.$this->pago['fecha']."\n";
        $texto .= 'Atendio: '.($this->pago['empleado_nombre'] ?? 'No registrado')."\n";
        return $texto;
    }

    protected function pie(): string {
        return "------------------------------\n¡Gracias por su preferencia!";
    }
}
