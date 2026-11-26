-- Ejecutar una vez en la base restaurante_oax ya instalada.
USE restaurante_oax;
ALTER TABLE comandas
 MODIFY tipo_pedido ENUM('cliente','mostrador','entrega') NOT NULL DEFAULT 'cliente';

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
