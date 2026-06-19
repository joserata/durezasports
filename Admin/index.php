<?php
session_start();
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = $_POST['username_or_email'];
    $password = $_POST['password'];

    $sql = "SELECT id, nombre, contrasena FROM usuarios WHERE nombre = ? OR correo = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username_or_email, $username_or_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['contrasena'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['nombre'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error_message = "Usuario o contraseña incorrectos.";
    }

    mysqli_stmt_close($stmt);
}
?>

<?php include '../header.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #e9ecef, #f8f9fa);
    }
    .login-card {
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,.1);
    }
    .login-title {
        font-weight: 600;
        color: #333;
    }
    .form-control {
        border-radius: 8px;
    }
    .btn-login {
        border-radius: 8px;
        padding: 10px;
        font-weight: 500;
    }
</style>

<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card login-card">
            <div class="card-body p-4">

                <h3 class="text-center login-title mb-4">
                    🔐 Iniciar Sesión
                </h3>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger text-center">
                        <?= $error_message ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Usuario o correo</label>
                        <input type="text"
                               name="username_or_email"
                               class="form-control"
                               placeholder="usuario@correo.com"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="••••••••"
                               required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-login">
                            Entrar
                        </button>
                    </div>
                </form>

                <hr>

                <div class="text-center">
                    <a href="forgot_password.php" class="d-block mb-2">
                        ¿Olvidaste tu contraseña?
                    </a>
                    <a href="register.php">
                        Crear una cuenta
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<?php mysqli_close($conn); ?>
<?php include '../footer2.php'; ?>