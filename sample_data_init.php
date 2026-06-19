<?php
require 'conexion.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Inicializador de Datos de Ejemplo (Reestructurado)</h1>";

$sql = "
-- Crear tabla insumos
CREATE TABLE IF NOT EXISTS `insumos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `unidad_medida` varchar(50) DEFAULT NULL,
  `cantidad_actual` float DEFAULT 0,
  `cantidad_minima` float DEFAULT 0,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Crear tabla materiasprimas
CREATE TABLE IF NOT EXISTS `materiasprimas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `unidad_medida` varchar(50) DEFAULT NULL,
  `cantidad_actual` float DEFAULT 0,
  `cantidad_minima` float DEFAULT 0,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar datos de ejemplo en la tabla prendas (ya existente)
INSERT IGNORE INTO prendas (id, nombre, descripcion, precio, deporte, tipo) VALUES
(1, 'Camiseta Deportiva', 'Camiseta de manga corta para deportes', 25, 1, 'superior'),
(2, 'Pantaloneta Futbol', 'Pantaloneta corta para jugar futbol', 20, 1, 'inferior');

-- Insertar datos de ejemplo en la tabla Tallas (actualizado sin campos de consumo)
INSERT IGNORE INTO Tallas (id, prenda_id, talla, pecho, largo, manga, espalda) VALUES
(1, 1, 'S', 45, 65, 20, 40),
(2, 1, 'M', 48, 68, 21, 42),
(3, 1, 'L', 51, 71, 22, 44),
(4, 1, 'XL', 54, 74, 23, 46),
(5, 2, 'S', 30, 40, 0, 0),
(6, 2, 'M', 32, 42, 0, 0),
(7, 2, 'L', 34, 44, 0, 0),
(8, 2, 'XL', 36, 46, 0, 0);

-- Insertar datos de ejemplo en la tabla insumos
INSERT IGNORE INTO insumos (id, nombre, descripcion, unidad_medida, cantidad_actual, cantidad_minima) VALUES
(1, 'Etiqueta Marca', 'Etiqueta de la marca', 'unidades', 1000, 100),
(2, 'Hilo Poliéster Blanco', 'Hilo para costura', 'metros', 500, 50),
(3, 'Botones', 'Botones para prenda', 'unidades', 200, 20),
(4, 'Elástico Cintura', 'Elástico para cintura de pantaloneta', 'metros', 500, 50),
(5, 'Cremallera', 'Cremallera para bolsillo', 'unidades', 200, 20);

-- Insertar datos de ejemplo en la tabla materiasprimas
INSERT IGNORE INTO materiasprimas (id, nombre, descripcion, unidad_medida, cantidad_actual, cantidad_minima) VALUES
(1, 'Tela Dry-Fit Roja', 'Tela principal para camisetas', 'metros', 300, 30),
(2, 'Tela Algodón Blanca', 'Tela para forros', 'metros', 200, 20),
(3, 'Tela Satín Azul', 'Tela para detalles', 'metros', 150, 15);

-- Insertar datos de ejemplo en la tabla consumo_detallado
-- Consumo para Camiseta Deportiva (prenda_id=1)
INSERT IGNORE INTO consumo_detallado (prenda_id, talla_id, tipo_material, material_id, cantidad) VALUES
-- Camiseta S (talla_id=1)
(1, 1, 'materia_prima', 1, 1.2), -- Tela Dry-Fit Roja
(1, 1, 'insumo', 2, 0.05),    -- Hilo Poliéster Blanco
(1, 1, 'insumo', 1, 1),      -- Etiqueta Marca
-- Camiseta M (talla_id=2)
(1, 2, 'materia_prima', 1, 1.3),
(1, 2, 'insumo', 2, 0.05),
(1, 2, 'insumo', 1, 1),
-- Camiseta L (talla_id=3)
(1, 3, 'materia_prima', 1, 1.4),
(1, 3, 'insumo', 2, 0.06),
(1, 3, 'insumo', 1, 1),
-- Camiseta XL (talla_id=4)
(1, 4, 'materia_prima', 1, 1.5),
(1, 4, 'insumo', 2, 0.06),
(1, 4, 'insumo', 1, 1),

-- Consumo para Pantaloneta Futbol (prenda_id=2)
-- Pantaloneta S (talla_id=5)
(2, 5, 'materia_prima', 1, 0.8), -- Tela Dry-Fit Roja
(2, 5, 'insumo', 2, 0.03),    -- Hilo Poliéster Blanco
(2, 5, 'insumo', 4, 0.7),     -- Elástico Cintura
(2, 5, 'insumo', 1, 1),      -- Etiqueta Marca
-- Pantaloneta M (talla_id=6)
(2, 6, 'materia_prima', 1, 0.9),
(2, 6, 'insumo', 2, 0.03),
(2, 6, 'insumo', 4, 0.7),
(2, 6, 'insumo', 1, 1),
-- Pantaloneta L (talla_id=7)
(2, 7, 'materia_prima', 1, 1.0),
(2, 7, 'insumo', 2, 0.04),
(2, 7, 'insumo', 4, 0.8),
(2, 7, 'insumo', 1, 1),
-- Pantaloneta XL (talla_id=8)
(2, 8, 'materia_prima', 1, 1.1),
(2, 8, 'insumo', 2, 0.04),
(2, 8, 'insumo', 4, 0.8),
(2, 8, 'insumo', 1, 1);
";

echo "<p>Ejecutando script para crear/actualizar tablas e insertar datos de ejemplo...</p>";

if (mysqli_multi_query($conn, $sql)) {
    // To clear the results from the buffer
    while (mysqli_next_result($conn)) {;}
    echo "<p style='color:green; font-weight:bold;'>¡Éxito! Las tablas han sido creadas/actualizadas y los datos de ejemplo insertados.</p>";
} else {
    echo "<p style='color:red; font-weight:bold;'>Error al crear/actualizar tablas o insertar datos: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);

echo "<hr>";
echo "<p><b>Siguientes pasos:</b></p>";
echo "<ol>";
echo "<li>Ahora puedes cerrar esta pestaña.</li>";
echo "<li>Continuaremos con la reescritura de `gestion_consumo.php` y `calculadora_costos.php`.</li>";
echo "</ol>";

?>
