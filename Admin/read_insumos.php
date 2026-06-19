<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';

$sql = "SELECT * FROM insumos";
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

    .stock-low {
        color: #dc3545;
        font-weight: 600;
    }

    .stock-ok {
        color: #198754;
        font-weight: 600;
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
                <h3 class="page-title">📦 Gestión de Insumos</h3>
                <a href="create_insumos.php" class="btn btn-primary">
                    + Nuevo Insumo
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
                                    <th>Descripción</th>
                                    <th>Unidad</th>
                                    <th>Cantidad</th>
                                    <th>Mínimo</th>
                                    <th>Actualizado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><strong><?= htmlspecialchars($row['nombre']) ?></strong></td>
                                            <td><?= htmlspecialchars($row['descripcion']) ?></td>
                                            <td><?= $row['unidad_medida'] ?></td>

                                            <td class="<?= $row['cantidad_actual'] <= $row['cantidad_minima'] ? 'stock-low' : 'stock-ok'; ?>">
                                                <?= $row['cantidad_actual'] ?>
                                            </td>

                                            <td><?= $row['cantidad_minima'] ?></td>
                                            <td><?= $row['fecha_actualizacion'] ?></td>

                                            <td class="text-center">
                                                <a href="update_insumos.php?id=<?= $row['id'] ?>"
                                                   class="btn btn-soft btn-sm w-100">
                                                    ✏️ Editar
                                                </a>
                                                <a href="delete_insumos.php?id=<?= $row['id'] ?>"
                                                   class="btn btn-danger btn-sm w-100"
                                                   onclick="return confirm('¿Deseas eliminar este insumo?');">
                                                    🗑️ Eliminar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            No hay insumos registrados.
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