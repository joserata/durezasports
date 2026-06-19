<!-- FontAwesome 6 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<?php
include('header.php');
include('conexion.php'); // Conexión a la DB

// Obtener todas las definiciones ordenadas por id
$definiciones = [];
$sql = "SELECT id, nombre, descripcion FROM definiciones ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $definiciones[] = $row;
    }
}

// Iconos de FontAwesome para cada card
$iconos = [
    'fas fa-info-circle',
    'fas fa-bolt',
    'fas fa-star',
    'fas fa-check-circle',
    'fas fa-lightbulb',
    'fas fa-trophy',
    'fas fa-shield-alt'
];
?>

<!-- Estilos -->
<style>
.container-definiciones {
    padding: 50px 20px;
    background-color: #f8f9fa;
}
.definicion-card {
    background-color: #ffffff;
    border-radius: 10px;
    border-top: 5px solid #C8A189;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    padding: 25px;
    transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
    text-align: center;
}
.definicion-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.2);
}
.definicion-card h3 {
    margin-bottom: 15px;
    color: #333;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}
.definicion-card p {
    color: #555;
    line-height: 1.6;
}
.definicion-card i {
    font-size: 1.8rem;
    color: #C8A189; /* Color del icono */
    transition: transform 0.5s, color 0.5s;
}
.definicion-card:hover i {
    transform: rotate(360deg) scale(1.3);
    color: #000; /* Color al hacer hover */
}
</style>

<div class="container-fluid container-definiciones">
  
    
    <?php if(count($definiciones) > 0): ?>
        <div class="row justify-content-center">
            <?php foreach($definiciones as $index => $def): ?>
                <?php 
                  $icono = $iconos[$index % count($iconos)]; 
                ?>
                <div class="col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <div class="definicion-card">
                        <h3>
                            <i class="<?php echo $icono; ?>"></i>
                            <?php echo htmlspecialchars($def['nombre']); ?>
                        </h3>
                        <p><?php echo nl2br(htmlspecialchars($def['descripcion'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center">No hay definiciones para mostrar.</p>
    <?php endif; ?>
</div>

<?php
include('footer.php');
?>

