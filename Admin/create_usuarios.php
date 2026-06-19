<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $rol = $_POST['rol'];

    $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, correo, contrasena, rol)
            VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $nombre, $correo, $hashed_password, $rol);

    if (mysqli_stmt_execute($stmt)) {
        session_start();
        $_SESSION['message'] = "Usuario creado exitosamente.";
        $_SESSION['message_type'] = "success";
        header("Location: read_usuarios.php");
        exit();
    } else {
        $message = "Error al crear usuario: " . mysqli_error($conn);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt);
}
?>

<?php include '../header.php'; ?>

<style>
    body {
        background-color: #f4f6f9;
    }

    .page-title {
        font-weight: 600;
        color: #333;
    }

    .form-card {
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,.08);
        border: none;
    }

    .form-label {
        font-weight: 500;
        color: #555;
    }

    .form-control, .form-select {
        border-radius: 8px;
    }
</style>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <div class="container-fluid mt-4">

            <!-- Encabezado -->
            <div class="mb-4">
                <h3 class="page-title">👤 Crear Usuario</h3>
                <p class="text-muted mb-0">
                    Registra un nuevo usuario y asigna su rol en el sistema.
                </p>
            </div>

            <!-- Formulario -->
            <div class="card form-card col-lg-6">
                <div class="card-body">

                    <?php if (isset($message)): ?>
                        <div class="alert alert-<?= $message_type; ?> alert-dismissible fade show">
                            <?= $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text"
                                   name="nombre"
                                   class="form-control"
                                   placeholder="Nombre completo"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email"
                                   name="correo"
                                   class="form-control"
                                   placeholder="usuario@correo.com"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password"
                                   name="contrasena"
                                   class="form-control"
                                   placeholder="••••••••"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Rol</label>
                            <select name="rol" class="form-select">
                                <option value="operador">Operador</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                💾 Crear Usuario
                            </button>
                            <a href="read_usuarios.php" class="btn btn-secondary">
                                ↩ Volver
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php
if ($conn) {
    mysqli_close($conn);
}
include '../footer.php';
?>