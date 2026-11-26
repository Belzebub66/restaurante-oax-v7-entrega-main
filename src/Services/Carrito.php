<?php
declare(strict_types=1);
require_once __DIR__ . '/Catalogo.php';
final class Carrito {
    public static function lineas(): array { return self::lineasDe($_SESSION['carrito'] ?? []); }
    public static function lineasDe(array $entradas): array {
        $lineas = [];
        foreach ($entradas as $index => $entrada) {
            if (!is_array($entrada)) { continue; }
            try {
                $producto = Catalogo::construir((string)$entrada['id'], (array)$entrada['extras']);
                $cantidad = (int)$entrada['cantidad'];
                if ($cantidad < 1 || $cantidad > 20) { continue; }
                $lineas[] = ['index'=>$index,'id'=>$entrada['id'],'extras'=>$entrada['extras'],'cantidad'=>$cantidad,
                    'descripcion'=>$producto->getDescription(),'unitario'=>$producto->getCost(),'subtotal'=>$producto->getCost()*$cantidad];
            } catch (InvalidArgumentException $e) { continue; }
        }
        return $lineas;
    }
    public static function totalDe(array $entradas): float { return array_sum(array_column(self::lineasDe($entradas), 'subtotal')); }
    public static function total(): float { return array_sum(array_column(self::lineas(), 'subtotal')); }
    public static function cantidad(): int { return array_sum(array_column(self::lineas(), 'cantidad')); }
}
