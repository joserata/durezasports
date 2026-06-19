<?php
$status_msg = '';
$msg_class = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // --- Sanitize and Validate Input ---
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"]));
    $phone = strip_tags(trim($_POST["phone"]));
    $message = strip_tags(trim($_POST["message"]));

    // --- Basic Validation ---
    if (empty($name) || empty($subject) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status_msg = "Por favor, complete todos los campos requeridos.";
        $msg_class = 'alert-danger';
    } else {
        // --- Email Details ---
        $to = 'sorportedureza@gmail.com'; // Your email address
        $email_subject = "Nuevo Mensaje de Contacto: " . $subject;

        // Email Headers
        $headers = "From: " . $name . " <" . $email . ">\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "MIME-Version: 1.0\r\n";

        // Email Body (HTML)
        $email_body = "<html><body>";
        $email_body .= "<h2>Nuevo Mensaje desde el Formulario de Contacto</h2>";
        $email_body .= "<p><strong>Nombre:</strong> {$name}</p>";
        $email_body .= "<p><strong>Email:</strong> {$email}</p>";
        $email_body .= "<p><strong>Teléfono:</strong> {$phone}</p>";
        $email_body .= "<h3>Mensaje:</h3>";
        $email_body .= "<p>" . nl2br($message) . "</p>";
        $email_body .= "</body></html>";

        // --- Send Email ---
        if (mail($to, $email_subject, $email_body, $headers)) {
            $status_msg = "¡Gracias por contactarnos! Tu mensaje ha sido enviado exitosamente.";
            $msg_class = 'alert-success';
        } else {
            $status_msg = "Hubo un error al enviar tu mensaje. Por favor, intenta de nuevo más tarde.";
            $msg_class = 'alert-danger';
        }
    }
}
?>
<!-- FontAwesome 6 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<?php include('header.php'); ?>

<style>
    .contact-container {
        background-color: #f8f9fa;
        padding: 60px 0;
    }
    .contact-form-wrapper, .contact-info-wrapper {
        background-color: #ffffff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        height: 100%;
    }
    .contact-form-wrapper .form-control {
        border-radius: 5px;
        padding: 12px;
        border: 1px solid #ddd;
    }
    .contact-form-wrapper .form-control:focus {
        border-color: #C8A189;
        box-shadow: 0 0 0 0.2rem rgba(200, 161, 137, 0.25);
    }
    .contact-title {
        color: #C8A189;
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 30px;
    }
    .btn-submit {
        background-color: #C8A189;
        color: white;
        font-weight: bold;
        padding: 12px 30px;
        border-radius: 5px;
        transition: background-color 0.3s;
    }
    .btn-submit:hover {
        background-color: #b38e76;
        color: white;
    }
    .contact-info-wrapper h3 {
        color: #C8A189;
        font-weight: bold;
    }
    .contact-info-wrapper p {
        margin-bottom: 20px;
        font-size: 1.1rem;
        color: #555;
    }
    .contact-info-wrapper i {
        color: #C8A189;
        font-size: 1.5rem;
        margin-right: 15px;
        width: 30px;
        text-align: center;
    }
    .logo-contact {
        max-width: 180px;
        margin-bottom: 20px;
    }
</style>

<div class="container-fluid contact-container">
    <div class="container">
        <div class="row">
            <!-- Formulario de Contacto -->
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="contact-form-wrapper">
                    <div class="text-center">
                        <img src="images/logo.jpeg" alt="Logo Dureza" class="logo-contact">
                        <h2 class="contact-title">Ponte en Contacto</h2>
                    </div>

                    <?php if (!empty($status_msg)): ?>
                        <div class="alert <?php echo $msg_class; ?>" role="alert">
                            <?php echo $status_msg; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Teléfono (Opcional)</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="subject" class="form-label">Asunto</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Mensaje</label>
                            <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-submit">Enviar Mensaje</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Información de Contacto -->
            <div class="col-lg-5">
                <div class="contact-info-wrapper">
                    <h3 class="mb-4">Información de Contacto</h3>
                    <p><i class="fas fa-envelope"></i> sorportedureza@gmail.com</p>
                    <p><i class="fas fa-phone"></i> +57 123 456 7890</p>
                    <p><i class="fas fa-map-marker-alt"></i> Calle Falsa 123, Ciudad, País</p>
                    <hr>
                    <div class="map-responsive mt-4">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322813!2d-75.569939785734!3d6.194698228856507!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e46827a3e3291a9%3A0x5a3f193f5d07854a!2sParque%20Lleras!5e0!3m2!1ses!2sco!4v1633049395628!5m2!1ses!2sco" width="100%" height="300" style="border:0; border-radius: 5px;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>