<?php
/** Diagnóstico local: ejecutar con php tools/diagnosticar_bd.php */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Uso exclusivo desde terminal.');
}
require_once __DIR__ . '/../config/database.php';
try {
    $pdo = conexion();
    echo "Conexión a MariaDB: OK\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Conexión a MariaDB: ERROR. Comprueba Apache/XAMPP, usuario, contraseña y base restaurante_oax.\n");
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
$schema = (string)$pdo->query('SELECT DATABASE()')->fetchColumn();
$tablas = ['usuarios','comandas','detalle_comanda','detalle_ingrediente','pagos','notificaciones','entregas'];
$columnas = [
    'comandas' => ['id_comanda','estado','total','subtotal','descuento','promocion','id_usuario','tipo_pedido','nombre_referencia','id_empleado_registro'],
    'pagos' => ['id_pago','id_comanda','metodo','importe','efectivo_recibido','cambio','id_empleado'],
    'entregas' => ['id_comanda','destinatario','telefono','domicilio','referencias','estado','id_repartidor'],
    'notificaciones' => ['id_notificacion','id_usuario','id_comanda','mensaje','fecha','leida'],
];
$errores = 0;
$consulta = $pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?');
$consultaCol = $pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?');
foreach ($tablas as $tabla) {
    $consulta->execute([$schema,$tabla]);
    if ((int)$consulta->fetchColumn() !== 1) {
        echo "FALTA TABLA: {$tabla}\n";
        ++$errores;
        continue;
    }
    echo "OK tabla: {$tabla}\n";
    foreach ($columnas[$tabla] ?? [] as $columna) {
        $consultaCol->execute([$schema,$tabla,$columna]);
        if ((int)$consultaCol->fetchColumn() !== 1) {
            echo "  FALTA COLUMNA: {$tabla}.{$columna}\n";
            ++$errores;
        }
    }
}
if ($errores) {
    echo "\nSe detectaron {$errores} faltantes. Revisa sql/REPARAR_BD_EXISTENTE.sql y las instrucciones.\n";
    exit(2);
}
echo "\nEstructura mínima: OK. Si persiste el error, revisa el registro de errores PHP/Apache.\n";
