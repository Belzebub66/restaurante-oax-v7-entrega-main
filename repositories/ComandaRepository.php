<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Builder/PedidoEntrega.php';
require_once __DIR__ . '/../src/Prototype/Orden.php';
final class ComandaRepository {
    public function __construct(private PDO $pdo) {}
    public function crear(array $lineas, float $total, ?float $subtotal=null, float $descuento=0, string $promocion="ninguna", ?int $idUsuario=null, ?string $referencia=null, ?int $idEmpleadoRegistro=null, ?PedidoEntrega $entrega=null): int {
        if (!$lineas) { throw new InvalidArgumentException('Carrito vacío.'); }
        if (($idUsuario === null) === ($idEmpleadoRegistro === null)) { throw new InvalidArgumentException('Indica un cliente registrado o un empleado de mostrador.'); }
        if ($idEmpleadoRegistro !== null && ($referencia === null || trim($referencia) === '' || strlen($referencia) > 100)) { throw new InvalidArgumentException('Escribe una referencia de 1 a 100 caracteres.'); }
        if ($entrega !== null && ($idUsuario === null || $idEmpleadoRegistro !== null)) { throw new InvalidArgumentException('La entrega a domicilio requiere un pedido de cliente registrado.'); }
        $this->pdo->beginTransaction();
        try {
            $tipoPedido = $entrega !== null ? 'entrega' : ($idEmpleadoRegistro === null ? 'cliente' : 'mostrador');
            $stmt = $this->pdo->prepare('INSERT INTO comandas (estado, total, subtotal, descuento, promocion, id_usuario, tipo_pedido, nombre_referencia, id_empleado_registro) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute(['Tomada', $total, $subtotal ?? $total, $descuento, $promocion, $idUsuario, $tipoPedido, $referencia, $idEmpleadoRegistro]);
            $id = (int)$this->pdo->lastInsertId();
            if ($entrega !== null) {
                $stmtEntrega = $this->pdo->prepare('INSERT INTO entregas (id_comanda, destinatario, telefono, domicilio, referencias) VALUES (?, ?, ?, ?, ?)');
                $stmtEntrega->execute([$id, $entrega->destinatario(), $entrega->telefono(), $entrega->domicilio(), $entrega->referencias()]);
            }
            $stmtDetalle = $this->pdo->prepare('INSERT INTO detalle_comanda (id_comanda, producto_id, descripcion, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?, ?)');
            $stmtExtra = $this->pdo->prepare('INSERT INTO detalle_ingrediente (id_detalle, ingrediente) VALUES (?, ?)');
            foreach ($lineas as $linea) {
                $stmtDetalle->execute([$id, $linea['id'], $linea['descripcion'], $linea['cantidad'], $linea['unitario'], $linea['subtotal']]);
                $idDetalle = (int)$this->pdo->lastInsertId();
                foreach ($linea['extras'] as $extra) { $stmtExtra->execute([$idDetalle, $extra]); }
            }
            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) { $this->pdo->rollBack(); }
            throw $e;
        }
    }
    public function delCliente(int $idUsuario): array {
        $s=$this->pdo->prepare('SELECT c.id_comanda, c.fecha, c.estado, c.total, c.subtotal, c.descuento, c.promocion, c.id_usuario, c.tipo_pedido, d.domicilio, d.estado AS estado_entrega FROM comandas c LEFT JOIN entregas d ON d.id_comanda = c.id_comanda WHERE c.id_usuario = ? ORDER BY c.id_comanda DESC');
        $s->execute([$idUsuario]);return $s->fetchAll();
    }
    public function prototipoOrden(int $idComanda, int $idUsuario): ?Orden {
        $stmt = $this->pdo->prepare(
            'SELECT c.id_comanda, c.estado, c.promocion, c.tipo_pedido,
                    e.destinatario, e.telefono, e.domicilio, e.referencias
             FROM comandas c
             LEFT JOIN entregas e ON e.id_comanda = c.id_comanda
             WHERE c.id_comanda = ? AND c.id_usuario = ?'
        );
        $stmt->execute([$idComanda, $idUsuario]);
        $comanda = $stmt->fetch();
        if (!$comanda) {
            return null;
        }

        $stmt = $this->pdo->prepare(
            'SELECT d.id_detalle, d.producto_id, d.cantidad, i.ingrediente
             FROM detalle_comanda d
             LEFT JOIN detalle_ingrediente i ON i.id_detalle = d.id_detalle
             WHERE d.id_comanda = ?
             ORDER BY d.id_detalle, i.id_detalle_ingrediente'
        );
        $stmt->execute([$idComanda]);
        $detalles = [];
        foreach ($stmt->fetchAll() as $fila) {
            $idDetalle = (int)$fila['id_detalle'];
            if (!isset($detalles[$idDetalle])) {
                $detalles[$idDetalle] = [
                    'producto_id'=>$fila['producto_id'],
                    'cantidad'=>(int)$fila['cantidad'],
                    'extras'=>[],
                ];
            }
            if ($fila['ingrediente'] !== null) {
                $detalles[$idDetalle]['extras'][] = (string)$fila['ingrediente'];
            }
        }

        $datosEntrega = null;
        if ($comanda['tipo_pedido'] === 'entrega') {
            $datosEntrega = [
                'destinatario'=>$comanda['destinatario'],
                'telefono'=>$comanda['telefono'],
                'domicilio'=>$comanda['domicilio'],
                'referencias'=>$comanda['referencias'],
            ];
        }
        return Orden::desdeDatos($comanda, array_values($detalles), $datosEntrega);
    }
    public function recientes(): array {
        return $this->pdo->query("SELECT c.id_comanda, c.fecha, c.estado, c.total, c.subtotal, c.descuento, c.promocion, c.id_usuario, COALESCE(u.nombre, NULLIF(c.nombre_referencia, ''), 'Pedido de mostrador') AS cliente_nombre, c.tipo_pedido, c.id_empleado_registro, e.nombre AS empleado_registro_nombre, d.destinatario, d.telefono AS telefono_entrega, d.domicilio, d.referencias AS referencias_entrega, d.estado AS estado_entrega, d.id_repartidor FROM comandas c LEFT JOIN usuarios u ON u.id_usuario = c.id_usuario LEFT JOIN usuarios e ON e.id_usuario = c.id_empleado_registro LEFT JOIN entregas d ON d.id_comanda = c.id_comanda ORDER BY c.id_comanda DESC LIMIT 40")->fetchAll();
    }
    public function detalle(int $id): array {
        $stmt=$this->pdo->prepare('SELECT descripcion, cantidad, precio_unitario, subtotal FROM detalle_comanda WHERE id_comanda = ? ORDER BY id_detalle');
        $stmt->execute([$id]); return $stmt->fetchAll();
    }
    public function buscar(int $id): ?array {
        $stmt = $this->pdo->prepare('SELECT id_comanda, fecha, estado, total, subtotal, descuento, promocion, id_usuario, tipo_pedido, nombre_referencia, id_empleado_registro FROM comandas WHERE id_comanda = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    // Actualización condicional: evita perder cambios si otra ventana avanzó la comanda.
    public function cambiarEstado(int $id, string $esperado, string $nuevo, ?callable $alCambiar = null): bool {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('UPDATE comandas SET estado = ? WHERE id_comanda = ? AND estado = ?');
            $stmt->execute([$nuevo, $id, $esperado]);
            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }
            if ($nuevo === 'Lista') {
                $entrega = $this->pdo->prepare("UPDATE entregas SET estado = 'Lista para repartir' WHERE id_comanda = ? AND estado = 'En preparación'");
                $entrega->execute([$id]);
            }
            if ($alCambiar !== null) {
                $alCambiar();
            }
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
    public function notificarMeserosLista(int $idComanda): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO notificaciones (id_usuario, id_comanda, mensaje)
             SELECT id_usuario, ?, ? FROM usuarios WHERE rol = 'empleado'"
        );
        $stmt->execute([$idComanda, "El pedido #{$idComanda} está listo para entregar."]);
    }
    public function contarNotificacionesNoLeidas(int $idUsuario): int {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM notificaciones WHERE id_usuario = ? AND leida = 0');
        $stmt->execute([$idUsuario]);
        return (int)$stmt->fetchColumn();
    }
    public function notificacionesDelEmpleado(int $idUsuario): array {
        $stmt = $this->pdo->prepare(
            'SELECT id_notificacion, id_comanda, mensaje, fecha, leida
             FROM notificaciones WHERE id_usuario = ? ORDER BY fecha DESC, id_notificacion DESC LIMIT 50'
        );
        $stmt->execute([$idUsuario]);
        return $stmt->fetchAll();
    }
    public function marcarNotificacionesComoLeidas(int $idUsuario): void {
        $stmt = $this->pdo->prepare('UPDATE notificaciones SET leida = 1 WHERE id_usuario = ? AND leida = 0');
        $stmt->execute([$idUsuario]);
    }
    // Comprueba el pago real de una comanda; no depende del historial limitado a 40 registros.
    public function estaPagada(int $id): bool {
        $stmt = $this->pdo->prepare('SELECT 1 FROM pagos WHERE id_comanda = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() !== false;
    }
    public function comandasPagadas(array $ids): array {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn(int $id): bool => $id > 0)));
        if (!$ids) { return []; }
        $marcadores = implode(', ', array_fill(0, count($ids), '?'));
        $stmt = $this->pdo->prepare("SELECT DISTINCT id_comanda FROM pagos WHERE id_comanda IN ($marcadores)");
        $stmt->execute($ids);
        return array_fill_keys(array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN)), true);
    }
    public function pagos(): array {
        return $this->pdo->query("SELECT p.id_comanda, p.metodo, p.importe, p.efectivo_recibido, p.cambio, p.fecha, COALESCE(u.nombre, NULLIF(c.nombre_referencia, ''), 'Pedido de mostrador') AS cliente_nombre, COALESCE(e.nombre, 'No registrado') AS empleado_nombre FROM pagos p JOIN comandas c ON c.id_comanda = p.id_comanda LEFT JOIN usuarios u ON u.id_usuario = c.id_usuario LEFT JOIN usuarios e ON e.id_usuario = p.id_empleado ORDER BY p.id_pago DESC LIMIT 40")->fetchAll();
    }
    public function pagoDeComanda(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT p.metodo, p.importe, p.efectivo_recibido, p.cambio, p.fecha, COALESCE(e.nombre, 'No registrado') AS empleado_nombre FROM pagos p LEFT JOIN usuarios e ON e.id_usuario = p.id_empleado WHERE p.id_comanda = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
    public function registrarPago(int $id, string $metodo, callable $validar, ?float $efectivoRecibido = null, ?int $idEmpleado = null): void {
        if ($idEmpleado === null || $idEmpleado < 1) { throw new DomainException('Se requiere un empleado autenticado para cobrar.'); }
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('SELECT total, estado FROM comandas WHERE id_comanda = ? FOR UPDATE');
            $stmt->execute([$id]);
            $comanda = $stmt->fetch();
            if (!$comanda) { throw new InvalidArgumentException('La comanda no existe.'); }
            if ($comanda['estado'] !== 'Lista') { throw new DomainException('Solo se cobran comandas listas para servir.'); }
            $existe = $this->pdo->prepare('SELECT id_pago FROM pagos WHERE id_comanda = ?');
            $existe->execute([$id]);
            if ($existe->fetch()) { throw new DomainException('Esta comanda ya fue cobrada.'); }
            $importe = (float)$comanda['total'];
            if (!$validar($importe)) { throw new DomainException('No fue posible completar el cobro: verifica el importe recibido o los datos de la tarjeta de prueba.'); }
            // El importe siempre se toma de la base de datos, no del formulario.
            // Solo se calcula cambio cuando se introdujo efectivo válido.
            $cambio = null;
            if ($metodo === 'efectivo') {
                if ($efectivoRecibido === null || !is_finite($efectivoRecibido) || $efectivoRecibido < $importe) {
                    throw new DomainException('El efectivo recibido es insuficiente.');
                }
                $cambio = round($efectivoRecibido - $importe, 2);
            }
            $insert = $this->pdo->prepare(
                'INSERT INTO pagos (id_comanda, metodo, importe, efectivo_recibido, cambio, id_empleado) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $insert->execute([$id, $metodo, $importe, $metodo === 'efectivo' ? $efectivoRecibido : null, $cambio, $idEmpleado]);
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) { $this->pdo->rollBack(); }
            throw $e;
        }
    }

}
