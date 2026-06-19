<!-- FontAwesome 6 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<?php
include('header.php');

// Array de servicios (en lugar de obtenerlos de la DB)
$servicios = [
    [
        'nombre' => 'Diseño Personalizado',
        'descripcion' => 'Creamos diseños únicos y exclusivos para tu equipo, club o evento. Trabajamos contigo para plasmar tu identidad en cada prenda.'
    ],
    [
        'nombre' => 'Sublimación de Alta Calidad',
        'descripcion' => 'Utilizamos tecnología de sublimación de última generación para asegurar colores vibrantes, duraderos y diseños sin límites en tus uniformes.'
    ],
    [
        'nombre' => 'Confección a Medida',
        'descripcion' => 'Ofrecemos confección precisa y de alta calidad en una amplia gama de tallas. Cada prenda es elaborada con atención al detalle para un ajuste perfecto.'
    ],
    [
        'nombre' => 'Venta de Insumos',
        'descripcion' => 'Proveemos materiales e insumos de primera calidad para la confección de ropa deportiva, garantizando la durabilidad y el rendimiento.'
    ],
    [
        'nombre' => 'Envíos a Nivel Nacional',
        'descripcion' => 'Gestionamos y enviamos tus pedidos a cualquier parte del país de manera segura y eficiente, asegurando que lleguen a tiempo.'
    ],
    [
        'nombre' => 'Asesoría Deportiva',
        'descripcion' => 'Te ayudamos a elegir los mejores materiales, diseños y tipos de prendas según la disciplina deportiva y tus necesidades específicas.'
    ]
];

// Iconos de FontAwesome para cada card
$iconos = [
    'fas fa-palette',
    'fas fa-print',
    'fas fa-tshirt',
    'fas fa-box-open',
    'fas fa-shipping-fast',
    'fas fa-hands-helping'
];


?>

<!-- Estilos -->
<style>
.container-servicios {
    padding: 50px 20px;
    background-color: #f8f9fa;
}
.servicio-card {
    background-color: #ffffff;
    border-radius: 10px;
    border-top: 5px solid #C8A189;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    padding: 25px;
    transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
    text-align: center;
    height: 100%; /* Para que todas las cards tengan la misma altura */
}
.servicio-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.2);
}
.servicio-card h3 {
    margin-bottom: 15px;
    color: #333;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}
.servicio-card p {
    color: #555;
    line-height: 1.6;
}
.servicio-card i {
    font-size: 1.8rem;
    transition: transform 0.5s, color 0.5s;
}
.servicio-card:hover i {
    transform: rotate(360deg) scale(1.3);
    color: #000; /* Color al hacer hover */
}
</style>

<div class="container-fluid container-servicios">
    <h2 class="text-center mb-5" style="color: #C8A189; font-weight: bold; text-transform: uppercase;">Nuestros Servicios</h2>
    
    <?php if(count($servicios) > 0): ?>
        <div class="row justify-content-center">
            <?php foreach($servicios as $index => $servicio): ?>
                <?php 
                  $icono = $iconos[$index % count($iconos)]; 
                ?>
                <div class="col-lg-4 col-md-6 col-sm-12 d-flex align-items-stretch mb-4">
                    <div class="servicio-card" style="border-top-color: <?php echo $color; ?>;">
                        <h3>
                            <i class="<?php echo $icono; ?>" style="color: #C8A189;"></i>
                            <?php echo htmlspecialchars($servicio['nombre']); ?>
                        </h3>
                        <p><?php echo nl2br(htmlspecialchars($servicio['descripcion'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center">No hay servicios para mostrar.</p>
    <?php endif; ?>
</div>

<?php
include('footer.php');
?>
