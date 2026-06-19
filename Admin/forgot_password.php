<?php
include '..\conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    // Check if email exists
    $sql = "SELECT id FROM usuarios WHERE correo = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        // Generate a unique token
        $token = bin2hex(random_bytes(32));

        // Store token in password_resets table
        $sql_insert_token = "INSERT INTO password_resets (email, token) VALUES (?, ?) ON DUPLICATE KEY UPDATE token = ?, created_at = CURRENT_TIMESTAMP";
        $stmt_insert_token = mysqli_prepare($conn, $sql_insert_token);
        mysqli_stmt_bind_param($stmt_insert_token, "sss", $email, $token, $token);
        mysqli_stmt_execute($stmt_insert_token);
        mysqli_stmt_close($stmt_insert_token);

        // Send email (placeholder - requires mail server configuration)
        $reset_link = "http://localhost/dureza/Admin/reset_password.php?token=" . $token . "&email=" . urlencode($email);
        $subject = "Restablecer tu contraseña";
        $message = "Hola,\n\nHaz solicitado restablecer tu contraseña. Haz clic en el siguiente enlace para continuar:\n" . $reset_link . "\n\nSi no solicitaste esto, puedes ignorar este correo.\n\nSaludos,\nTu equipo";
        $headers = "From: no-reply@yourdomain.com\r\n" .
                   "Reply-To: no-reply@yourdomain.com\r\n" .
                   "X-Mailer: PHP/" . phpversion();

        // In a real application, you would use a robust email library like PHPMailer
        if (mail($email, $subject, $message, $headers)) {
            $message_text = "Se ha enviado un enlace de restablecimiento de contraseña a tu correo electrónico.";
            $message_type = "success";
        } else {
            $message_text = "Error al enviar el correo de restablecimiento. Por favor, verifica la configuración de tu servidor de correo.";
            $message_type = "danger";
        }
    } else {
        $message_text = "No se encontró ninguna cuenta con ese correo electrónico.";
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt);
}
?>

<?php include '..\header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h1 class="text-center">Recuperar Contraseña</h1>
                </div>
                <div class="card-body">
                    <?php if (isset($message_text)): ?>
                        <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                            <?php echo $message_text; ?>
                        </div>
                    <?php endif; ?>
                    <form action="forgot_password.php" method="post">
                        <div class="form-group">
                            <label for="email">Ingresa tu correo electrónico:</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Enviar Enlace de Restablecimiento</button>
                    </form>
                    <hr>
                    <p class="text-center"><a href="index.php">Volver al Inicio de Sesión</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php mysqli_close($conn); ?>
<?php include '..\footer.php'; ?>