<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
$cliente = usuarioActual();
if ($cliente && $cliente['rol'] !== 'cliente') {http_response_code(403);exit('Solo los clientes pueden modificar pedidos.');}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
validarToken();
$accion = (string)($_POST['accion'] ?? '');
try {
    $historial = new CarritoCaretaker($_SESSION);
    if ($accion === 'agregar') {
        $id = (string)($_POST['producto'] ?? '');
        $cantidad = filter_var($_POST['cantidad'] ?? null, FILTER_VALIDATE_INT);
        if ($cantidad === false || $cantidad === null || $cantidad < 1 || $cantidad > 20) throw new InvalidArgumentException('Cantidad válida: de 1 a 20.');
        $extras = $_POST['extras'] ?? [];
        if (!is_array($extras) || count($extras)>2) throw new InvalidArgumentException('Ingredientes inválidos.');
        $extras = array_values(array_unique(array_map('strval', $extras)));
        Catalogo::construir($id,$extras);
        $historial->registrar($_SESSION['carrito'] ?? []);
        $_SESSION['carrito'][] = ['id'=>$id,'extras'=>$extras,'cantidad'=>$cantidad];
        mensaje('Producto agregado a tu comanda.','ok');
    } elseif ($accion === 'quitar') {
        $index=filter_var($_POST['index'] ?? null,FILTER_VALIDATE_INT);
        if ($index!==false && $index!==null && isset($_SESSION['carrito'][$index])) {
            $historial->registrar($_SESSION['carrito']);
            unset($_SESSION['carrito'][$index]);
            $_SESSION['carrito']=array_values($_SESSION['carrito']);
            mensaje('Producto retirado. Puedes deshacerlo.','ok');
        }
    } elseif ($accion === 'deshacer') {
        $_SESSION['carrito']=$historial->deshacer($_SESSION['carrito'] ?? []);
        mensaje('Última modificación deshecha.','ok');
    } elseif ($accion === 'duplicar') {
        if (!$cliente) {header('Location: login.php');exit;}
        $idOriginal = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($idOriginal === false || $idOriginal === null || $idOriginal < 1) {
            throw new InvalidArgumentException('Folio de pedido inválido.');
        }
        require_once __DIR__.'/src/Facade/RestauranteFacade.php';
        $repo = new ComandaRepository(conexion());
        $prototipo = $repo->prototipoOrden($idOriginal, (int)$cliente['id_usuario']);
        if ($prototipo === null) {
            throw new InvalidArgumentException('No encontramos ese pedido en tu historial.');
        }
        $copia = $prototipo->duplicar();
        $nuevoId = (new RestauranteFacade($repo))->confirmar(
            $copia->lineas(),
            $copia->subtotal(),
            $copia->promocion(),
            (int)$cliente['id_usuario'],
            null,
            null,
            $copia->entrega()
        );
        $copia->asignarNuevoId($nuevoId);
        mensaje($copia->entrega() !== null
            ? "Se repitió el pedido como #{$nuevoId}. Quedará pendiente de repartidor cuando esté listo."
            : "Se repitió el pedido como comanda #{$nuevoId}.",'ok');
        header('Location: mis-comandas.php');exit;
    } elseif ($accion === 'confirmar') {
        if (!$cliente) {header('Location: login.php');exit;}
        require_once __DIR__.'/src/Facade/RestauranteFacade.php';
        $facade=new RestauranteFacade(new ComandaRepository(conexion()));
        $tipoPedido = (string)($_POST['tipo_pedido'] ?? 'local');
        $entrega = null;
        if ($tipoPedido === 'domicilio') {
            require_once __DIR__.'/src/Builder/PedidoEntregaBuilder.php';
            $entrega = (new PedidoEntregaBuilder())
                ->conDestinatario((string)($_POST['destinatario'] ?? ''))
                ->conTelefono((string)($_POST['telefono_entrega'] ?? ''))
                ->conDomicilio((string)($_POST['domicilio'] ?? ''))
                ->conReferencias((string)($_POST['referencias_entrega'] ?? ''))
                ->construir();
        } elseif ($tipoPedido !== 'local') {
            throw new InvalidArgumentException('Selecciona una modalidad de pedido válida.');
        }
        $id=$facade->confirmar(Carrito::lineas(),Carrito::total(),(string)($_POST['promocion']??'ninguna'),(int)$cliente['id_usuario'],null,null,$entrega);
        $_SESSION['carrito']=[];
        $historial->limpiar();
        mensaje($tipoPedido === 'domicilio'
            ? "Pedido de entrega #{$id} recibido. Quedará pendiente de repartidor cuando esté listo."
            : "Comanda #{$id} guardada correctamente.",'ok');
        header('Location: mis-comandas.php');exit;
    } else throw new InvalidArgumentException('Acción desconocida.');
} catch (InvalidArgumentException $e) {
    mensaje($e->getMessage(), 'error');
} catch (PDOException $e) {
    error_log($e->getMessage());
    mensaje('No se pudo conectar a la base de datos. Comprueba MariaDB y las tablas del proyecto. Consulta INSTRUCCIONES_REPARACION.txt.', 'error');
} catch (Throwable $e) {
    error_log($e->getMessage());
    mensaje('No se pudo completar la operación.', 'error');
}
header('Location: index.php#pedido'); exit;
