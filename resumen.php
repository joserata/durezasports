<?php
require 'conexion.php';

$message = '';
$message_type = '';

// Fetch existing consumoporprenda data for display
$consumoporprenda_display_sql = "
    SELECT
        cpp.id,
        cpp.fecha_calculo,
        p.nombre AS nombre_prenda,
        t.talla AS nombre_talla,
        cpp.cantidad_uniformes,
        cpp.total_costo_estimado,
        cpp.resumen_materiales_json
    FROM
        consumoporprenda cpp
    JOIN
        prendas p ON cpp.prenda_id = p.id
    JOIN
        Tallas t ON cpp.talla_id = t.id
    ORDER BY
        cpp.fecha_calculo DESC
";
$consumoporprenda_display = mysqli_query($conn, $consumoporprenda_display_sql);
if (!$consumoporprenda_display) { die("Error en la consulta de resumen: " . mysqli_error($conn) . "<br>SQL: " . htmlspecialchars($consumoporprenda_display_sql)); }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen de Cálculos de Consumo</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .material-detail {
            font-size: 0.9em;
            color: #555;
            margin-top: 5px;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
        .material-detail p {
            margin: 2px 0;
        }
        .disponible-ok { color: green; }
        .disponible-no { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Resumen de Cálculos de Consumo</h1>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($consumoporprenda_display) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Prenda</th>
                        <th>Talla</th>
                        <th>Cantidad Uniformes</th>
                        <th>Costo Estimado</th>
                        <th>Detalle Materiales</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($consumoporprenda_display)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['fecha_calculo']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombre_prenda']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombre_talla']); ?></td>
                            <td><?php echo htmlspecialchars($row['cantidad_uniformes']); ?></td>
                            <td>$<?php echo htmlspecialchars(number_format($row['total_costo_estimado'], 2)); ?></td>
                            <td>
                                <?php
                                $materiales_json = json_decode($row['resumen_materiales_json'], true);
                                if ($materiales_json && is_array($materiales_json)) {
                                    foreach ($materiales_json as $material) {
                                        $disponibilidadClass = $material['disponible'] ? 'disponible-ok' : 'disponible-no';
                                        $disponibilidadText = $material['disponible'] ? 'Sí' : 'No';
                                        echo '<div class="material-detail">';
                                        echo '<p><strong>' . htmlspecialchars($material['nombre']) . '</strong>: ' . htmlspecialchars(number_format($material['cantidad_total'], 4)) . ' ' . htmlspecialchars($material['unidad']) . '</p>';
                                        echo '<p>Costo: $' . htmlspecialchars(number_format($material['costo_total_material'], 2)) . ' | Disp: <span class="' . $disponibilidadClass . '">' . $disponibilidadText . '</span></p>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo 'No hay detalle.';
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay cálculos de consumo guardados aún.</p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php mysqli_close($conn); ?>
