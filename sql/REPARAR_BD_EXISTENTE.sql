-- RESTAURANTE OAX: reparar BD V7 previa que ya tiene usuarios, comandas y pagos.
-- NO elimina ni reinicia datos de pedidos. Compatible con reejecución: CREATE TABLE IF NOT EXISTS.
-- Haz un respaldo desde phpMyAdmin antes de importar.
-- NO importar si instalaste desde cero con el SQL completo del mismo ZIP: ya incluye las tablas.
USE restaurante_oax;

-- El equipo agregó entregas a domicilio: la tabla y el tercer valor del ENUM son necesarios.
ALTER TABLE comandas
  MODIFY COLUMN tipo_pedido ENUM('cliente','mostrador','entrega') NOT NULL DEFAULT 'cliente';

CREATE TABLE IF NOT EXISTS entregas (
 id_comanda INT UNSIGNED PRIMARY KEY,
 destinatario VARCHAR(100) NOT NULL,
 telefono VARCHAR(25) NOT NULL,
 domicilio VARCHAR(255) NOT NULL,
 referencias VARCHAR(500) NOT NULL DEFAULT '',
 estado ENUM('En preparación','Lista para repartir','En reparto','Entregada') NOT NULL DEFAULT 'En preparación',
 id_repartidor INT UNSIGNED NULL DEFAULT NULL,
 creada_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_entregas_estado (estado),
 INDEX idx_entregas_repartidor (id_repartidor),
 CONSTRAINT fk_entrega_comanda FOREIGN KEY (id_comanda) REFERENCES comandas(id_comanda) ON DELETE CASCADE,
 CONSTRAINT fk_entrega_repartidor FOREIGN KEY (id_repartidor) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Observer: cada empleado recibe un aviso cuando se completa la preparación.
CREATE TABLE IF NOT EXISTS notificaciones (
 id_notificacion BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_usuario INT UNSIGNED NOT NULL,
 id_comanda INT UNSIGNED NOT NULL,
 mensaje VARCHAR(255) NOT NULL,
 fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 leida TINYINT(1) NOT NULL DEFAULT 0,
 UNIQUE KEY uq_notificacion_usuario_comanda (id_usuario, id_comanda),
 INDEX idx_notificaciones_usuario_leida (id_usuario, leida),
 CONSTRAINT fk_notificacion_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
 CONSTRAINT fk_notificacion_comanda FOREIGN KEY (id_comanda) REFERENCES comandas(id_comanda) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
