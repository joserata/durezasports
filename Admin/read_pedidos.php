<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';

$sql = "SELECT p.id, p.fecha_pedido, p.estado, u.nombre AS nombre_usuario
        FROM pedidos p
        LEFT JOIN usuarios u ON p.usuario_id = u.id";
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

    .badge-estado {
        padding: 6px 10px;
        font-size: 0.85rem;
        border-radius: 20px;
    }

    .estado-pendiente {
        background-color: #fff3cd;
        color: #856404;
    }

    .estado-completado {
        background-color: #d1e7dd;
        color: #0f5132;
    }

    .estado-cancelado {
        background-color: #f8d7da;
        color: #842029;
    }

    .detalle-list {
        padding-left: 18px;
        margin-bottom: 0;
    }

    .detalle-list li {
        font-size: 0.9rem;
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
                <h3 class="page-title">🧾 Gestión de Pedidos</h3>
                <a href="create_pedidos.php" class="btn btn-primary">
                    + Nuevo Pedido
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
                                    <th>Fecha</th>
                                    <th>Usuario</th>
                                    <th>Estado</th>
                                    <th>Detalle</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= $row['id']; ?></td>
                                            <td><?= $row['fecha_pedido']; ?></td>
                                            <td><?= $row['nombre_usuario'] ?? 'N/A'; ?></td>

                                            <td>
                                                <?php
                                                    $estado = strtolower($row['estado']);
                                                    $class = match ($estado) {
                                                        'pendiente' => 'estado-pendiente',
                                                        'completado' => 'estado-completado',
                                                        'cancelado' => 'estado-cancelado',
                                                        default => 'badge bg-secondary'
                                                    };
                                                ?>
                                                <span class="badge badge-estado <?= $class; ?>">
                                                    <?= ucfirst($row['estado']); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?php
                                                $detalle_sql = "SELECT dp.cantidad, pr.nombre AS nombre_prenda
                                                                FROM detallepedidos dp
                                                                JOIN prendas pr ON dp.prenda_id = pr.id
                                                                WHERE dp.pedido_id = ?";
                                                $detalle_stmt = mysqli_prepare($conn, $detalle_sql);
                                                mysqli_stmt_bind_param($detalle_stmt, "i", $row['id']);
                                                mysqli_stmt_execute($detalle_stmt);
                                                $detalle_result = mysqli_stmt_get_result($detalle_stmt);
                                                ?>

                                                <?php if ($detalle_result && mysqli_num_rows($detalle_result) > 0): ?>
                                                    <ul class="detalle-list">
                                                        <?php while ($detalle = mysqli_fetch_assoc($detalle_result)): ?>
                                                            <li><?= $detalle['cantidad']; ?> × <?= $detalle['nombre_prenda']; ?></li>
                                                        <?php endwhile; ?>
                                                    </ul>
                                                <?php else: ?>
                                                    <span class="text-muted">Sin detalles</span>
                                                <?php endif; ?>

                                                <?php mysqli_stmt_close($detalle_stmt); ?>
                                            </td>

                                            <td class="text-center">
                                                <a href="update_pedidos.php?id=<?= $row['id']; ?>"
                                                   class="btn btn-soft btn-sm w-100">
                                                    ✏️ Editar
                                                </a>
                                                <a href="delete_pedidos.php?id=<?= $row['id']; ?>"
                                                   class="btn btn-danger btn-sm w-100"
                                                   onclick="return confirm('¿Eliminar este pedido?');">
                                                    🗑️ Eliminar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No hay pedidos registrados.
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
include '../footer2.php';
?>