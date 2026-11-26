-- Ejecutar una vez en la base restaurante_oax ya instalada.
USE restaurante_oax;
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
