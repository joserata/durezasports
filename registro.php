<?php
include 'conexion.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $correo = $_POST['email'];
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar'];

    if ($password != $confirmar) {
        $error = "Las contraseñas no coinciden.";
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $rol = "cliente";
        $activo = "1";

        $sql = "INSERT INTO usuarios 
                (nombre, correo, contrasena, rol, activo) 
                VALUES (?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($conn, $sql)) {

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $nombre,
                $correo,
                $hash,
                $rol,
                $activo
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?registro=ok");
                exit;
            } else {
                $error = "Error al registrar usuario: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5 mb-5 d-flex justify-content-center">

    <div class="card shadow" style="width: 450px; border-radius: 15px;">

        <div class="card-header bg-success text-white text-center">
            📝 Registro de Usuario
        </div>

        <div class="card-body">

            <?php if ($error) { ?>
                <div class="alert alert-danger">
                    <?= $error ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="form-group mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Correo</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Confirmar Contraseña</label>
                    <input type="password" name="confirmar" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Crear cuenta
                </button>

            </form>

            <hr>

            <p class="text-center">
                ¿Ya tienes cuenta?
                <a href="login.php">Inicia sesión</a>
            </p>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>