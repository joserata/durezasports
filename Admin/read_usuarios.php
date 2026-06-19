<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';

$sql = "SELECT * FROM usuarios";
$result = mysqli_query($conn, $sql);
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

    .table-card {
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,.08);
        border: none;
    }

    .table thead {
        background-color: #f1f3f5;
    }

    .table th {
        font-weight: 600;
        color: #555;
        white-space: nowrap;
        text-align: center;
    }

    .table td {
        text-align: center;
        vertical-align: middle;
    }

    .role-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .role-admin {
        background-color: #fde2e2;
        color: #842029;
    }

    .role-user {
        background-color: #e7f1ff;
        color: #0d6efd;
    }

    .btn-soft {
        background-color: #e9ecef;
        color: #333;
        border-radius: 6px;
        margin-bottom: 5px;
    }

    .btn-soft:hover {
        background-color: #dee2e6;
    }
</style>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <div class="container-fluid mt-4">

            <!-- Alertas -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show">
                    <?= $_SESSION['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                ?>
            <?php endif; ?>

            <!-- Encabezado -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="page-title">👥 Gestión de Usuarios</h3>
                <a href="create_usuarios.php" class="btn btn-primary">
                    + Nuevo Usuario
                </a>
            </div>

            <!-- Tabla -->
            <div class="card table-card">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Rol</th>
                                    <th>Creado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= $row['id']; ?></td>
                                            <td><strong><?= htmlspecialchars($row['nombre']); ?></strong></td>
                                            <td><?= htmlspecialchars($row['correo']); ?></td>
                                            <td>
                                                <?php
                                                    $rol = strtolower($row['rol']);
                                                    $rolClass = $rol === 'admin' ? 'role-admin' : 'role-user';
                                                ?>
                                                <span class="role-badge <?= $rolClass; ?>">
                                                    <?= ucfirst($row['rol']); ?>
                                                </span>
                                            </td>
                                            <td><?= $row['fecha_creacion']; ?></td>
                                            <td>
                                                <a href="update_usuarios.php?id=<?= $row['id']; ?>"
                                                   class="btn btn-soft btn-sm w-100">
                                                    ✏️ Editar
                                                </a>
                                                <a href="delete_usuarios.php?id=<?= $row['id']; ?>"
                                                   class="btn btn-danger btn-sm w-100"
                                                   onclick="return confirm('¿Eliminar este usuario?');">
                                                    🗑️ Eliminar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No hay usuarios registrados.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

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