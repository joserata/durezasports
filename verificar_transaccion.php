<?php
session_start();
include('conexion.php');
include('header.php');

// 🔐 Seguridad: debe estar logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 📦 Datos recibidos del pago
$codigo = $_POST['codigo'] ?? '';
$total = $_POST['total'] ?? 0;

// ❌ Validación básica
if (!$codigo || !$total) {
    echo "<div class='container mt-5'>
            <div class='alert alert-danger'>
                Datos de transacción inválidos.
            </div>
            <a href='articulos.php' class='btn btn-dark'>Volver</a>
          </div>";
    include('footer.php');
    exit;
}

// 🧠 Aquí podrías validar contra BD (opcional)
// Ejemplo futuro: SELECT * FROM pagos WHERE codigo = ?

// 🟢 Simulación de verificación exitosa
$estado = "APROBADA";

// 🧹 Vaciar carrito después del pago
unset($_SESSION['carrito_articulos']);
$cantidad_carrito = 0;
?>

<div class="container mt-5 mb-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            ✅ Transacción Verificada
        </div>

        <div class="card-body">

            <h4 class="text-success">Pago aprobado correctamente</h4>

            <hr>

            <p><strong>👤 Usuario:</strong> <?php echo $_SESSION['user_name']; ?></p>

            <p><strong>🔢 Código de transacción:</strong> <?php echo $codigo; ?></p>

            <p><strong>💰 Total pagado:</strong>
                $<?php echo number_format($total, 0, ',', '.'); ?>
            </p>

            <p>
                <strong>Estado:</strong>
                <span class="badge bg-success">
                    <?php echo $estado; ?>
                </span>
            </p>

            <hr>

            <div class="alert alert-info">
                🧾 Tu compra ha sido registrada correctamente.  
                En un sistema real aquí se guardaría en la base de datos.
            </div>

            <a href="articulos.php" class="btn btn-dark w-100">
                Volver a la tienda
            </a>

        </div>

    </div>

</div>

<?php include('footer.php'); ?>