<?php
declare(strict_types=1);
require_once __DIR__ . '/../Decorator/ProductoBase.php';
require_once __DIR__ . '/../Decorator/QuesilloDecorator.php';
require_once __DIR__ . '/../Decorator/TasajoDecorator.php';
require_once __DIR__ . '/../Composite/ProductoCompuesto.php';

final class Catalogo {
    private const ITEMS = [
        'tlayuda' => ['nombre'=>'Tlayuda sencilla','precio'=>65.00,'categoria'=>'Antojitos','emoji'=>'🫓','descripcion'=>'Crujiente, con frijoles y asiento.','extras'=>['quesillo','tasajo']],
        'taco' => ['nombre'=>'Taco de tasajo','precio'=>30.00,'categoria'=>'Antojitos','emoji'=>'🌮','descripcion'=>'Tortilla caliente y tasajo asado.','extras'=>['quesillo']],
        'quesadilla' => ['nombre'=>'Quesadilla','precio'=>35.00,'categoria'=>'Antojitos','emoji'=>'🧀','descripcion'=>'Tortilla dorada y queso fundido.','extras'=>['tasajo']],
        'memela' => ['nombre'=>'Memela oaxaqueña','precio'=>32.00,'categoria'=>'Antojitos','emoji'=>'🫓','descripcion'=>'Masa recién hecha, asiento, frijol y salsa.','extras'=>['quesillo']],
        'empanada' => ['nombre'=>'Empanada de amarillo','precio'=>48.00,'categoria'=>'Antojitos','emoji'=>'🥟','descripcion'=>'Empanada de maíz con mole amarillo tradicional.','extras'=>[]],
        'molote' => ['nombre'=>'Molote de papa','precio'=>38.00,'categoria'=>'Antojitos','emoji'=>'🥔','descripcion'=>'Crujiente por fuera, suave por dentro y con salsa.','extras'=>['quesillo']],
        'jamaica' => ['nombre'=>'Agua de jamaica','precio'=>25.00,'categoria'=>'Bebidas','emoji'=>'🥤','descripcion'=>'Fresca, frutal y ligeramente ácida.','extras'=>[]],
        'horchata' => ['nombre'=>'Agua de horchata','precio'=>25.00,'categoria'=>'Bebidas','emoji'=>'🥛','descripcion'=>'Refrescante, cremosa y con canela.','extras'=>[]],
        'tamarindo' => ['nombre'=>'Agua de tamarindo','precio'=>25.00,'categoria'=>'Bebidas','emoji'=>'🍹','descripcion'=>'Agua fresca con el sabor agridulce del tamarindo.','extras'=>[]],
    ];
    private const COMBOS = [
        'combo_tlayuda' => [
            'nombre'=>'Combo Tlayuda','categoria'=>'Combos','emoji'=>'🍽️',
            'descripcion'=>'Una tlayuda sencilla y un agua de jamaica. Ahorra $5.',
            'componentes'=>['tlayuda'=>1,'jamaica'=>1],'ahorro'=>5.00,
        ],
        'paquete_familiar' => [
            'nombre'=>'Paquete Familiar','categoria'=>'Combos','emoji'=>'👨‍👩‍👧‍👦',
            'descripcion'=>'Dos tlayudas sencillas y dos aguas de jamaica. Ahorra $20.',
            'componentes'=>['tlayuda'=>2,'jamaica'=>2],'ahorro'=>20.00,
        ],
    ];

    public static function todos(): array {
        $productos = self::ITEMS;
        foreach (self::COMBOS as $id => $combo) {
            $compuesto = self::construirCombo($id);
            $productos[$id] = [
                'nombre'=>$combo['nombre'],'precio'=>$compuesto->getCost(),
                'categoria'=>$combo['categoria'],'emoji'=>$combo['emoji'],
                'descripcion'=>$combo['descripcion'],'extras'=>[],
            ];
        }
        return $productos;
    }

    public static function obtener(string $id): ?array {
        if (isset(self::ITEMS[$id])) {
            return self::ITEMS[$id];
        }
        $productos = self::todos();
        return $productos[$id] ?? null;
    }

    public static function construir(string $id, array $extras): IProducto {
        if (isset(self::COMBOS[$id])) {
            if ($extras) {
                throw new InvalidArgumentException('Los combos no permiten ingredientes adicionales.');
            }
            return self::construirCombo($id);
        }
        $item = self::ITEMS[$id] ?? null;
        if ($item === null) { throw new InvalidArgumentException('Producto desconocido.'); }
        $extras = array_values(array_unique($extras));
        foreach ($extras as $extra) {
            if (!in_array($extra, $item['extras'], true)) {
                throw new InvalidArgumentException('Ingrediente no permitido para este platillo.');
            }
        }
        $producto = new ProductoBase($item['nombre'], $item['precio']);
        if (in_array('quesillo', $extras, true)) { $producto = new QuesilloDecorator($producto); }
        if (in_array('tasajo', $extras, true)) { $producto = new TasajoDecorator($producto); }
        return $producto;
    }

    private static function construirCombo(string $id): ProductoCompuesto {
        $combo = self::COMBOS[$id];
        $producto = new ProductoCompuesto($combo['nombre'], $combo['ahorro']);
        foreach ($combo['componentes'] as $componenteId => $cantidad) {
            for ($i = 0; $i < $cantidad; $i++) {
                $producto->agregar(self::construir($componenteId, []));
            }
        }
        return $producto;
    }
}
