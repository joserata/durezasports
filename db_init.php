<?php
require 'conexion.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Inicializador de Base de Datos</h1>";

$sql = "
CREATE TABLE IF NOT EXISTS `prendas` (
  `id_prenda` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_prenda` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  PRIMARY KEY (`id_prenda`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `materiales` (
  `id_material` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_material` varchar(255) NOT NULL,
  `unidad_medida` varchar(50) NOT NULL,
  `costo_por_unidad` decimal(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_material`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `consumo_material_talla` (
  `id_consumo` int(11) NOT NULL AUTO_INCREMENT,
  `id_prenda` int(11) NOT NULL,
  `id_talla` int(11) NOT NULL,
  `id_material` int(11) NOT NULL,
  `cantidad` decimal(10,4) NOT NULL,
  PRIMARY KEY (`id_consumo`),
  KEY `fk_prenda` (`id_prenda`),
  KEY `fk_material` (`id_material`),
  CONSTRAINT `consumo_material_talla_ibfk_1` FOREIGN KEY (`id_prenda`) REFERENCES `prendas` (`id_prenda`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `consumo_material_talla_ibfk_2` FOREIGN KEY (`id_material`) REFERENCES `materiales` (`id_material`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(255) NOT NULL UNIQUE,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`email`, `token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pedidos` (
  `id_pedido` INT AUTO_INCREMENT PRIMARY KEY,
  `fecha_pedido` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `id_usuario` INT NOT NULL,
  `estado_pedido` VARCHAR(50) NOT NULL,
  `total_pedido` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`id_usuario`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `deportes` (
  `id_deporte` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre_deporte` VARCHAR(255) NOT NULL UNIQUE,
  `descripcion_deporte` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tallas` (
  `id_talla` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre_talla` VARCHAR(50) NOT NULL UNIQUE,
  `descripcion_talla` TEXT,
  `id_prenda` INT,
  FOREIGN KEY (`id_prenda`) REFERENCES `prendas`(`id_prenda`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

echo "<p>Ejecutando script para crear las tablas: `prendas`, `materiales`, `consumo_material_talla`, `users`, `password_resets`, `pedidos`, `deportes`, y `tallas`...</p>";

if (mysqli_multi_query($conn, $sql)) {
    // To clear the results from the buffer
    while (mysqli_next_result($conn)) {;}
    echo "<p style='color:green; font-weight:bold;'>¡Éxito! Las tablas han sido creadas correctamente o ya existían.</p>";
} else {
    echo "<p style='color:red; font-weight:bold;'>Error al crear las tablas: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);

echo "<hr>";
echo "<p><b>Siguientes pasos:</b></p>";
echo "<ol>";
echo "<li>Ahora puedes cerrar esta pestaña.</li>";
echo "<li>Crearé los archivos PHP para gestionar los datos y la calculadora.</li>";
echo "</ol>";

?>
