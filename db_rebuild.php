<?php
require 'conexion.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Reconstrucción de Base de Datos</h1>";

$sql = "
-- Drop old consumption tables
DROP TABLE IF EXISTS `consumoinsumos`;
DROP TABLE IF EXISTS `consumomateriasprimas`;
DROP TABLE IF EXISTS `consumo_mp_por_talla`;

-- Modify Tallas table: Remove consumption columns
-- Check if columns exist before dropping to avoid errors on subsequent runs
ALTER TABLE `Tallas`
DROP COLUMN IF EXISTS `tela`,
DROP COLUMN IF EXISTS `hilo`,
DROP COLUMN IF EXISTS `botones`;

-- Create new unified consumption table
CREATE TABLE IF NOT EXISTS `consumo_detallado` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `prenda_id` INT(11) NOT NULL,
  `talla_id` INT(11) NOT NULL, -- ID de la entrada específica en la tabla Tallas
  `tipo_material` ENUM('insumo', 'materia_prima') NOT NULL,
  `material_id` INT(11) NOT NULL, -- ID del material (de insumos o materiasprimas)
  `cantidad` FLOAT NOT NULL, -- Cantidad de este material para UNA unidad de esta prenda y talla
  PRIMARY KEY (`id`),
  KEY `prenda_id` (`prenda_id`),
  KEY `talla_id` (`talla_id`),
  KEY `material_id` (`material_id`), -- This key is for indexing, not a FK
  CONSTRAINT `fk_cd_prenda` FOREIGN KEY (`prenda_id`) REFERENCES `prendas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cd_talla` FOREIGN KEY (`talla_id`) REFERENCES `Tallas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
  -- material_id cannot have FK directly because it points to two tables
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create new summary table
CREATE TABLE IF NOT EXISTS `consumoporprenda` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `fecha_calculo` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `prenda_id` INT(11) NOT NULL,
  `talla_id` INT(11) NOT NULL, -- ID de la entrada específica en la tabla Tallas
  `cantidad_uniformes` INT(11) NOT NULL,
  `total_costo_estimado` DECIMAL(10,2) NOT NULL,
  `resumen_materiales_json` TEXT, -- Para guardar un JSON con el detalle de materiales y cantidades
  PRIMARY KEY (`id`),
  KEY `prenda_id` (`prenda_id`),
  KEY `talla_id` (`talla_id`),
  CONSTRAINT `fk_cpp_prenda` FOREIGN KEY (`prenda_id`) REFERENCES `prendas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cpp_talla` FOREIGN KEY (`talla_id`) REFERENCES `Tallas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

echo "<p>Ejecutando script de reconstrucción de la base de datos...</p>";

if (mysqli_multi_query($conn, $sql)) {
    // To clear the results from the buffer
    while (mysqli_next_result($conn)) {;}
    echo "<p style='color:green; font-weight:bold;'>¡Éxito! La base de datos ha sido reestructurada.</p>";
} else {
    echo "<p style='color:red; font-weight:bold;'>Error al reestructurar la base de datos: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);

echo "<hr>";
echo "<p><b>Siguientes pasos:</b></p>";
echo "<ol>";
echo "<li>Ahora puedes cerrar esta pestaña.</li>";
echo "<li>Continuaremos con la actualización de `sample_data_init.php` y la reescritura de los archivos PHP.</li>";
echo "</ol>";

?>
