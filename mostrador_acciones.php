<?php
declare(strict_types=1);
require_once __DIR__.'/bootstrap.php';
$empleado = exigirRol('empleado');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: mostrador.php'); exit; }
validarToken();
$accion = (string)($_POST['accion'] ?? '');
if (!isset($_SESSION['mostrador_estado']) || !is_array($_SESSION['mostrador_estado'])) {
    $_SESSION['mostrador_estado'] = ['carrito'=>[], 'historial_carrito'=>[]];
}
$estado = &$_SESSION['mostrador_estado'];
try {
    $historial = new CarritoCaretaker($estado);
    if ($accion === 'agregar') {
        $id = (string)($_POST['producto'] ?? '');
        $cantidad = filter_var($_POST['cantidad'] ?? null, FILTER_VALIDATE_INT);
        if ($cantidad === false || $cantidad === null || $cantidad < 1 || $cantidad > 20) throw new InvalidArgumentException('La cantidad debe estar entre 1 y 20.');
        $extras = $_POST['extras'] ?? [];
        if (!is_array($extras) || count($extras) > 2) throw new InvalidArgumentException('Ingredientes inválidos.');
        $extras = array_values(array_unique(array_map('strval', $extras)));
        Catalogo::construir($id, $extras);
        $historial->registrar($estado['carrito']);
        $estado['carrito'][] = ['id'=>$id, 'extras'=>$extras, 'cantidad'=>$cantidad];
        mensaje('Producto agregado al pedido de mostrador.', 'ok');
    } elseif ($accion === 'quitar') {
        $index = filter_var($_POST['index'] ?? null, FILTER_VALIDATE_INT);
        if ($index === false || $index === null || !isset($estado['carrito'][$index])) throw new InvalidArgumentException('Producto no encontrado.');
        $historial->registrar($estado['carrito']);
        unset($estado['carrito'][$index]);
        $estado['carrito'] = array_values($estado['carrito']);
        mensaje('Producto retirado.', 'ok');
    } elseif ($accion === 'deshacer') {
        $estado['carrito'] = $historial->deshacer($estado['carrito']);
        mensaje('Se restauró el cambio anterior.', 'ok');
    } elseif ($accion === 'confirmar') {
        $nombre = trim((string)($_POST['nombre_referencia'] ?? ''));
        if ($nombre === '' || strlen($nombre) > 100) throw new InvalidArgumentException('Escribe un nombre o una referencia de hasta 100 caracteres.');
        if (!Carrito::lineasDe($estado['carrito'])) throw new InvalidArgumentException('Agrega al menos un producto.');
        require_once __DIR__.'/src/Facade/RestauranteFacade.php';
        $facade = new RestauranteFacade(new ComandaRepository(conexion()));
        $id = $facade->confirmar(Carrito::lineasDe($estado['carrito']), Carrito::totalDe($estado['carrito']), (string)($_POST['promocion'] ?? 'ninguna'), null, $nombre, (int)$empleado['id_usuario']);
        $estado['carrito'] = [];
        $historial->limpiar();
        mensaje("Pedido de mostrador #{$id} registrado para {$nombre}. Se cobrará en Caja cuando esté listo.", 'ok');
        header('Location: comandas.php'); exit;
    } else { throw new InvalidArgumentException('Acción no permitida.'); }
} catch (InvalidArgumentException|DomainException $e) {
    mensaje($e->getMessage(), 'error');
} catch (Throwable $e) {
    error_log($e->getMessage());
    mensaje('No se pudo completar el pedido. Comprueba que se importó el SQL de V7.', 'error');
}
header('Location: mostrador.php#pedido'); exit;
