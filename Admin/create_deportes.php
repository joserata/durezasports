<?php
include '../conexion.php'; // conexión a la BD

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['deporte']) && !empty(trim($_POST['deporte']))) {
        $deporte = trim($_POST['deporte']);

        $stmt = $conn->prepare("INSERT INTO deportes (deporte) VALUES (?)");
        if ($stmt) {
            $stmt->bind_param("s", $deporte);

            if ($stmt->execute()) {
                $message = "✅ Deporte creado correctamente";
                $message_type = "success";
            } else {
                $message = "❌ Error al ejecutar la consulta: " . $stmt->error;
                $message_type = "danger";
            }

            $stmt->close();
        } else {
            $message = "❌ Error en la preparación de la consulta: " . $conn->error;
            $message_type = "danger";
        }
    } else {
        $message = "❌ El campo 'deporte' es obligatorio";
        $message_type = "warning";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Deporte</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; }
        .danger { background-color: #f8d7da; color: #721c24; }
        .warning { background-color: #fff3cd; color: #856404; }
    </style>
</head>
<body>
    <h1>Crear Nuevo Deporte</h1>

    <?php if (!empty($message)): ?>
        <div class="alert <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form action="create_deportes.php" method="post">
        <label for="deporte">Nombre del Deporte:</label><br>
        <input type="text" id="deporte" name="deporte" required><br><br>
        <input type="submit" value="Crear Deporte">
    </form>

    <br>
    <a href="read_deportes.php">📋 Ver Deportes</a>
</body>
</html>
