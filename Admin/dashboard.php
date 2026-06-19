<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /");
    exit();
}

$username = $_SESSION['username'];
?>

<?php include '../header.php'; ?>

<style>
    body {
        background-color: #f4f6f9;
    }

    .admin-content {
        padding: 20px;
    }

    .dashboard-title {
        font-weight: 600;
        color: #333;
    }

    .welcome-box {
        background: linear-gradient(135deg, #0d6efd, #084298);
        color: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 6px 20px rgba(0,0,0,.15);
    }

    .dashboard-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 6px 15px rgba(0,0,0,.08);
        transition: transform .2s, box-shadow .2s;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,.15);
    }

    .dashboard-card i {
        font-size: 32px;
        color: #0d6efd;
    }

    .dashboard-card a {
        text-decoration: none;
        color: inherit;
    }
</style>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <div class="container-fluid">

            <!-- Bienvenida -->
            <div class="welcome-box">
                <h2>👋 Bienvenido, <?php echo htmlspecialchars($username); ?></h2>
                <p class="mb-0">
                    Desde aquí puedes administrar y controlar toda la información del sistema.
                </p>
            </div>

            <!-- Gestión -->
            <h4 class="dashboard-title mb-4">📊 Gestión de Datos</h4>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="bi bi-bag"></i>
                            <h5 class="mt-3">Prendas</h5>
                            <a href="read_prendas.php" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="bi bi-box-seam"></i>
                            <h5 class="mt-3">Materiales</h5>
                            <a href="read_materiales.php" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="bi bi-diagram-3"></i>
                            <h5 class="mt-3">Consumo por Talla</h5>
                            <a href="read_consumo_material_talla.php" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="bi bi-receipt"></i>
                            <h5 class="mt-3">Pedidos</h5>
                            <a href="read_pedidos.php" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="bi bi-trophy"></i>
                            <h5 class="mt-3">Deportes</h5>
                            <a href="read_deportes.php" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card dashboard-card">
                        <div class="card-body text-center">
                            <i class="bi bi-rulers"></i>
                            <h5 class="mt-3">Tallas</h5>
                            <a href="read_tallas.php" class="stretched-link"></a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<?php include '../footer2.php'; ?>