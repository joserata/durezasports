<?php
include '..\conexion.php';

$token = $_GET['token'] ?? '';
$email = $_GET['email'] ?? '';

// Validate token and email
$sql = "SELECT * FROM password_resets WHERE email = ? AND token = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)"; // Token valid for 1 hour
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $email, $token);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$reset_request = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$reset_request) {
    $error_message = "Enlace de restablecimiento inválido o expirado.";
} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_password = $_POST['new_password'];
        $confirm_new_password = $_POST['confirm_new_password'];

        if ($new_password !== $confirm_new_password) {
            $error_message = "Las contraseñas no coinciden.";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update user's password
            $sql_update_password = "UPDATE users SET password = ? WHERE email = ?";
            $stmt_update_password = mysqli_prepare($conn, $sql_update_password);
            mysqli_stmt_bind_param($stmt_update_password, "ss", $hashed_password, $email);
            
            if (mysqli_stmt_execute($stmt_update_password)) {
                // Delete the reset token
                $sql_delete_token = "DELETE FROM password_resets WHERE email = ?";
                $stmt_delete_token = mysqli_prepare($conn, $sql_delete_token);
                mysqli_stmt_bind_param($stmt_delete_token, "s", $email);
                mysqli_stmt_execute($stmt_delete_token);
                mysqli_stmt_close($stmt_delete_token);

                $success_message = "Tu contraseña ha sido restablecida exitosamente. Ahora puedes <a href=\"login.php\">iniciar sesión</a>.";
            } else {
                $error_message = "Error al restablecer la contraseña: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt_update_password);
        }
    }
}
?>

<?php include '..\header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h1 class="text-center">Restablecer Contraseña</h1>
                </div>
                <div class="card-body">
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!$reset_request || isset($error_message) || isset($success_message)): ?>
                        <!-- If link is invalid/expired or password was reset/failed, show only login link -->
                        <p class="text-center"><a href="login.php">Volver al Inicio de Sesión</a></p>
                    <?php else: ?>
                        <form action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>&email=<?php echo htmlspecialchars($email); ?>" method="post">
                            <div class="form-group">
                                <label for="new_password">Nueva Contraseña:</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_new_password">Confirmar Nueva Contraseña:</label>
                                <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Restablecer Contraseña</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php mysqli_close($conn); ?>
<?php include '..\footer.php'; ?>