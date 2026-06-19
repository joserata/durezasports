<?php
include('conexion.php');

$deporte_ids = $_GET['deporte_ids'] ?? '';
$html = '';

if (!empty($deporte_ids)) {
    $ids_array = array_map('intval', explode(',', $deporte_ids));
    $placeholders = implode(',', array_fill(0, count($ids_array), '?'));

    // Assuming 'prendas' table has an 'id_deporte' column
    $sql = "SELECT id, nombre FROM prendas WHERE id_deporte IN ($placeholders) ORDER BY nombre ASC";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, str_repeat('i', count($ids_array)), ...$ids_array);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $html .= '
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="prenda[]" value="' . $row['id'] . '" id="prenda_' . $row['id'] . '">
                    <label class="form-check-label" for="prenda_' . $row['id'] . '">
                        ' . htmlspecialchars($row['nombre']) . '
                    </label>
                </div>';
            }
        }
        mysqli_stmt_close($stmt);
    }
}

echo $html;
mysqli_close($conn);
?>