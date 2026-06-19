<?php
session_start();
include 'conexion.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, nombre, contrasena FROM usuarios WHERE correo = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {

        mysqli_stmt_bind_param($stmt, "s", $correo);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['contrasena'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];

            header("Location: articulos.php");
            exit;

        } else {
            $error = "Credenciales incorrectas.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5 mb-5 d-flex justify-content-center">

    <div class="card shadow" style="width: 420px; border-radius: 15px;">

        <div class="card-header bg-dark text-white text-center">
            🔐 Iniciar Sesión
        </div>

        <div class="card-body">

            <?php if ($error) { ?>
                <div class="alert alert-danger">
                    <?= $error ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="form-group mb-3">
                    <label>Correo</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-dark w-100">
                    Entrar
                </button>

            </form>

            <hr>

            <p class="text-center">
                ¿No tienes cuenta?
                <a href="registro.php">Regístrate</a>
            </p>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>