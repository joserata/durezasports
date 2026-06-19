<?php
require 'conexion.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Crear Tabla consumo_material_talla</h1>";

$sql = "
CREATE TABLE IF NOT EXISTS `consumo_material_talla` (
  `id_consumo` int(11) NOT NULL AUTO_INCREMENT,
  `id_prenda` int(11) NOT NULL,
  `id_talla` int(11) NOT NULL,
  `id_material` int(11) NOT NULL,
  `cantidad` decimal(10,4) NOT NULL,
  PRIMARY KEY (`id_consumo`),
  KEY `fk_prenda` (`id_prenda`),
  KEY `fk_talla` (`id_talla`),
  KEY `fk_material` (`id_material`),
  CONSTRAINT `consumo_material_talla_ibfk_1` FOREIGN KEY (`id_prenda`) REFERENCES `prendas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `consumo_material_talla_ibfk_2` FOREIGN KEY (`id_talla`) REFERENCES `Tallas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `consumo_material_talla_ibfk_3` FOREIGN KEY (`id_material`) REFERENCES `materiales` (`id_material`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

echo "<p>Ejecutando script para crear la tabla: `consumo_material_talla`...</p>";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green; font-weight:bold;'>¡Éxito! La tabla `consumo_material_talla` ha sido creada correctamente o ya existía.</p>";
} else {
    echo "<p style='color:red; font-weight:bold;'>Error al crear la tabla: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);

echo "<hr>";
echo "<p><b>Siguientes pasos:</b></p>";
echo "<ol>";
echo "<li>Ahora puedes cerrar esta pestaña.</li>";
echo "<li>Intenta recargar `gestion_consumo.php` o `calculadora_costos.php`.</li>";
echo "</ol>";

?>
