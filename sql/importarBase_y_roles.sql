-- RESTAURANTE OAX V7 - Instalación completa para base VACIA. Ejecutar UNA VEZ.
-- Incluye todas las tablas y cuentas de demostracion. NO usar sobre una BD existente.
-- Los nombres/datos en la base son de prueba, no una pasarela bancaria.
CREATE DATABASE IF NOT EXISTS restaurante_oax CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurante_oax;
CREATE TABLE IF NOT EXISTS comandas (
 id_comanda INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 estado VARCHAR(30) NOT NULL DEFAULT 'Tomada',
 total DECIMAL(10,2) NOT NULL,
 subtotal DECIMAL(10,2) NOT NULL DEFAULT 0,
 descuento DECIMAL(10,2) NOT NULL DEFAULT 0,
 promocion VARCHAR(30) NOT NULL DEFAULT 'ninguna',
 id_usuario INT UNSIGNED NULL DEFAULT NULL,
 tipo_pedido ENUM('cliente','mostrador','entrega') NOT NULL DEFAULT 'cliente',
 nombre_referencia VARCHAR(100) NULL DEFAULT NULL,
 id_empleado_registro INT UNSIGNED NULL DEFAULT NULL,
 INDEX idx_comandas_usuario (id_usuario),
 INDEX idx_comandas_empleado_registro (id_empleado_registro)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS detalle_comanda (
 id_detalle INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_comanda INT UNSIGNED NOT NULL,
 producto_id VARCHAR(40) NOT NULL,
 descripcion VARCHAR(255) NOT NULL,
 cantidad INT UNSIGNED NOT NULL,
 precio_unitario DECIMAL(10,2) NOT NULL,
 subtotal DECIMAL(10,2) NOT NULL,
 CONSTRAINT fk_detalle_comanda FOREIGN KEY (id_comanda) REFERENCES comandas(id_comanda)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS detalle_ingrediente (
 id_detalle_ingrediente INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_detalle INT UNSIGNED NOT NULL,
 ingrediente VARCHAR(50) NOT NULL,
 CONSTRAINT fk_ingrediente_detalle FOREIGN KEY (id_detalle) REFERENCES detalle_comanda(id_detalle)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS pagos (
 id_pago INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_comanda INT UNSIGNED NOT NULL UNIQUE,
 fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 metodo VARCHAR(20) NOT NULL,
 importe DECIMAL(10,2) NOT NULL,
 efectivo_recibido DECIMAL(10,2) NULL DEFAULT NULL,
 cambio DECIMAL(10,2) NULL DEFAULT NULL,
 id_empleado INT UNSIGNED NULL DEFAULT NULL,
 INDEX idx_pagos_empleado (id_empleado),
 CONSTRAINT fk_pago_comanda FOREIGN KEY (id_comanda) REFERENCES comandas(id_comanda)
) ENGINE=InnoDB;

-- Usuarios y relaciones (se añaden después de las tablas originales).
CREATE TABLE IF NOT EXISTS usuarios (
 id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL,
 correo VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 rol ENUM('cliente','empleado') NOT NULL DEFAULT 'cliente',
 creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
ALTER TABLE comandas ADD CONSTRAINT fk_comanda_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario);
ALTER TABLE comandas ADD CONSTRAINT fk_comanda_empleado_registro FOREIGN KEY (id_empleado_registro) REFERENCES usuarios(id_usuario);
ALTER TABLE pagos ADD CONSTRAINT fk_pago_empleado FOREIGN KEY (id_empleado) REFERENCES usuarios(id_usuario);

-- Cuentas compartidas para demostración. Cambiar antes de publicar en Internet.
INSERT INTO usuarios (nombre,correo,password_hash,rol) VALUES
 ('Cliente Demo','cliente@restauranteoax.test','$2y$12$Vgyx/P76yu7vbT2QIGgpP.UseNrNT9xd1Ev6DqiLDGgquxmb5gMxu','cliente'),
 ('Empleado Demo','empleado@restauranteoax.test','$2y$12$a96rpI0tDHnkkjjiYhf1b.zF5jhyPRK0wtF4BSwp9IrOuyofsFdkO','empleado');
