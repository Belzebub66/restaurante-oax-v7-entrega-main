<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Prototype/Orden.php';

function verificarPrototype(bool $condicion, string $descripcion): void {
    if (!$condicion) {
        throw new RuntimeException('Falló ' . $descripcion);
    }
    echo 'OK ' . $descripcion . PHP_EOL;
}

$original = Orden::desdeDatos(
    [
        'id_comanda'=>42,
        'estado'=>'Lista',
        'promocion'=>'porcentaje10',
        'tipo_pedido'=>'entrega',
    ],
    [
        ['producto_id'=>'tlayuda','cantidad'=>2,'extras'=>['quesillo','tasajo']],
        ['producto_id'=>'combo_tlayuda','cantidad'=>1,'extras'=>[]],
    ],
    [
        'destinatario'=>'María López',
        'telefono'=>'951 123 4567',
        'domicilio'=>'Av. Oaxaca 123, Centro',
        'referencias'=>'Casa junto al parque',
    ]
);
$copia = $original->duplicar();

verificarPrototype($original->id() === 42 && $original->estado() === 'Lista', 'conserva intacta la orden original');
verificarPrototype($copia->id() === null && $copia->estado() === 'Tomada', 'reinicia folio y estado de la copia');
verificarPrototype($copia->promocion() === 'porcentaje10', 'conserva la promoción del pedido');
verificarPrototype(count($copia->platillos()) === 2, 'clona todos los platillos de la orden');
verificarPrototype(
    $copia->lineas()[0]['extras'] === ['quesillo','tasajo']
        && $copia->lineas()[0]['cantidad'] === 2
        && $copia->lineas()[0]['unitario'] === 105.0,
    'mantiene cantidad, extras Decorator y precio del platillo'
);
verificarPrototype(
    $copia->platillos()[0]->producto() !== $original->platillos()[0]->producto(),
    'clona las instancias decoradas en vez de compartirlas'
);

$productoCompuestoOriginal = $original->platillos()[1]->producto();
$productoCompuestoCopia = $copia->platillos()[1]->producto();
verificarPrototype($productoCompuestoCopia !== $productoCompuestoOriginal, 'clona también los combos Composite');
$productoCompuestoCopia->agregar(new ProductoBase('Agua de horchata', 25.0));
verificarPrototype(
    $productoCompuestoOriginal->getCost() === 85.0
        && $productoCompuestoCopia->getCost() === 110.0,
    'los componentes del combo clonado son independientes'
);

verificarPrototype(
    $copia->entrega() !== null
        && $copia->entrega() !== $original->entrega()
        && $copia->entrega()->domicilio() === 'Av. Oaxaca 123, Centro',
    'clona los datos de entrega sin compartir el objeto original'
);
$copia->asignarNuevoId(43);
verificarPrototype($copia->id() === 43 && $original->id() === 42, 'asigna un folio nuevo solo a la copia');

if (in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    require_once __DIR__ . '/../repositories/ComandaRepository.php';
    $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('CREATE TABLE comandas (
        id_comanda INTEGER PRIMARY KEY AUTOINCREMENT, estado TEXT NOT NULL, total REAL NOT NULL,
        subtotal REAL NOT NULL, descuento REAL NOT NULL, promocion TEXT NOT NULL, id_usuario INTEGER,
        tipo_pedido TEXT NOT NULL, nombre_referencia TEXT, id_empleado_registro INTEGER
    )');
    $pdo->exec('CREATE TABLE entregas (
        id_comanda INTEGER PRIMARY KEY, destinatario TEXT NOT NULL, telefono TEXT NOT NULL,
        domicilio TEXT NOT NULL, referencias TEXT NOT NULL DEFAULT \'\',
        estado TEXT NOT NULL DEFAULT \'En preparación\', id_repartidor INTEGER
    )');
    $pdo->exec('CREATE TABLE detalle_comanda (
        id_detalle INTEGER PRIMARY KEY AUTOINCREMENT, id_comanda INTEGER NOT NULL,
        producto_id TEXT NOT NULL, descripcion TEXT NOT NULL, cantidad INTEGER NOT NULL,
        precio_unitario REAL NOT NULL, subtotal REAL NOT NULL
    )');
    $pdo->exec('CREATE TABLE detalle_ingrediente (
        id_detalle_ingrediente INTEGER PRIMARY KEY AUTOINCREMENT,
        id_detalle INTEGER NOT NULL, ingrediente TEXT NOT NULL
    )');
    $pdo->exec("INSERT INTO comandas VALUES (42,'Lista',295,295,0,'ninguna',8,'entrega',NULL,NULL)");
    $pdo->exec("INSERT INTO entregas (id_comanda,destinatario,telefono,domicilio,referencias) VALUES (42,'María López','9511234567','Av. Oaxaca 123, Centro','Casa junto al parque')");
    $pdo->exec("INSERT INTO detalle_comanda VALUES (1,42,'tlayuda','Tlayuda',2,105,210)");
    $pdo->exec("INSERT INTO detalle_comanda VALUES (2,42,'combo_tlayuda','Combo Tlayuda',1,85,85)");
    $pdo->exec("INSERT INTO detalle_ingrediente VALUES (1,1,'quesillo')");
    $pdo->exec("INSERT INTO detalle_ingrediente VALUES (2,1,'tasajo')");

    $repo = new ComandaRepository($pdo);
    verificarPrototype($repo->prototipoOrden(42, 9) === null, 'impide repetir pedidos de otro cliente');
    $prototipoPersistido = $repo->prototipoOrden(42, 8);
    verificarPrototype($prototipoPersistido !== null, 'recupera el prototipo del historial propio');
    $copiaPersistida = $prototipoPersistido->duplicar();
    $nuevoId = $repo->crear(
        $copiaPersistida->lineas(),
        $copiaPersistida->subtotal(),
        $copiaPersistida->subtotal(),
        0.0,
        $copiaPersistida->promocion(),
        8,
        null,
        null,
        $copiaPersistida->entrega()
    );
    $copiaPersistida->asignarNuevoId($nuevoId);
    $nuevaComanda = $pdo->query("SELECT estado, tipo_pedido FROM comandas WHERE id_comanda = {$nuevoId}")->fetch(PDO::FETCH_ASSOC);
    $nuevosExtras = $pdo->query(
        "SELECT COUNT(*) FROM detalle_ingrediente i JOIN detalle_comanda d ON d.id_detalle=i.id_detalle WHERE d.id_comanda={$nuevoId}"
    )->fetchColumn();
    $nuevaEntrega = $pdo->query("SELECT estado, domicilio FROM entregas WHERE id_comanda={$nuevoId}")->fetch(PDO::FETCH_ASSOC);
    verificarPrototype(
        $nuevaComanda['estado'] === 'Tomada' && $nuevaComanda['tipo_pedido'] === 'entrega',
        'persiste una comanda nueva con estado inicial y modalidad original'
    );
    verificarPrototype((int)$nuevosExtras === 2, 'persiste los mismos Decorators de ingredientes');
    verificarPrototype(
        $nuevaEntrega['estado'] === 'En preparación'
            && $nuevaEntrega['domicilio'] === 'Av. Oaxaca 123, Centro',
        'crea una entrega nueva con los datos del prototipo'
    );
} else {
    echo 'SKIP SQLite no está disponible para probar la persistencia.' . PHP_EOL;
}
