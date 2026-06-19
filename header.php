<?php
include 'conexion.php'; // Incluye el archivo de conexión a la base de datos
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Durezasports</title>

<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#000000">
<link rel="apple-touch-icon" href="/icons/icon-192.png">
<link rel="icon" href="/icons/icon-192.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<!-- Bootstrap CSS -->

<link rel="stylesheet" href="chabot/chatbot.css">
  <style>
    .top-bar {
      background-color: #000;
      color: #fff;
      padding: 20px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .top-bar i {
      margin-right: 10px;
    }
    .navbar-brand img {
      max-height: 80px; /* Logo más alto */
    }
    .navbar {
      padding: 15px 20px; /* Espaciado del menú */
    }
    .dropdown-menu {
      z-index: 1000; /* Para asegurar que los submenús se muestren correctamente */
    }
    .section-title {
      font-weight: bold;
      font-size: 1.5rem;
    }
    .section-subtitle {
      margin-top: 10px;
      color: #666;
    }
    .card {
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .card-footer {
      background-color: #000;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card-footer i {
      margin-right: 5px;
    }
    .card-title {
      font-weight: bold;
      text-transform: uppercase;
      margin-top: 10px;
      text-align: center;
    }

    .section-title {
      font-weight: bold;
      text-transform: uppercase;
      text-align: center;
      margin-bottom: 20px;
    }
    .underline {
      width: 50px;
      height: 3px;
      background-color: #000;
      margin: 0 auto 30px;
    }
    .card-title {
      font-weight: bold;
      text-transform: uppercase;
      text-align: center;
      margin-top: 10px;
    }
    .card-title::after {
      content: "";
      display: block;
      width: 40px;
      height: 2px;
      background-color: #666;
      margin: 5px auto;
    }
    .card {
      border: 1px solid #ccc;
      border-radius: 5px;
      height: 450px;
    }

    .section-title {
      font-weight: bold;
      text-transform: uppercase;
      text-align: center;
      margin-bottom: 20px;
    }
    .carousel-caption {
      font-size: 1rem;
      color: red;
    }
    .product-category {
      font-weight: bold;
      color: #555;
    }
    .product-title {
      font-size: 1rem;
      font-weight: bold;
      margin-top: 5px;
    }
    .card-body {
      padding: 10px;
    }
    .carousel-inner img {
      width: 100%;
      height: auto;
    }
    .bg-gray {
      background-color: #f5f5f5;
      padding: 50px 20px;
    }
    .section-title {
      font-weight: bold;
      font-size: 2rem;
    }
    .underline {
      display: inline-block;
      width: 100px;
      height: 3px;
      background-color: black;
      margin-top: 5px;
      margin-bottom: 15px;
    }
    .text-muted {
      margin-bottom: 20px;
      color: #6c757d;
    }
    .btn-arrow {
      background-color: black;
      color: white;
      border: none;
      font-size: 1.2rem;
      padding: 10px 20px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .file-names {
      color: red;
      font-size: 0.9rem;
      text-align: center;
    }
    .carousel-inner img {
      object-fit: cover;
      width: 100%;
      height: 100%;
    }
    .left-section {
      text-align: left;
    }
    .right-section {
      text-align: center;
    }
    .active-item {
    border-bottom: 2px solid red; /* Línea roja debajo del elemento */
  }
  .admin-wrapper {
        display: flex;
        min-height: 100vh; /* Ensure it takes full viewport height */
    }
    .sidebar {
        width: 250px;
        background-color: #343a40; /* Dark background for sidebar */
        color: #fff;
        padding: 20px;
        box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    }
    .sidebar h2 {
        color: #fff;
        text-align: center;
        margin-bottom: 30px;
    }
    .sidebar ul {
        list-style: none;
        padding: 0;
    }
    .sidebar ul li {
        margin-bottom: 10px;
    }
    .sidebar ul li a {
        color: #fff;
        text-decoration: none;
        display: block;
        padding: 10px 15px;
        border-radius: 5px;
    }
    .sidebar ul li a:hover {
        background-color: #007bff; /* Highlight on hover */
    }
    .admin-content {
        flex-grow: 1; /* Take remaining space */
        padding: 20px;
        background-color: #f8f9fa; /* Light background for content */
    }
  </style>

<!-- Loader -->
<style>
/* Fondo semi-transparente y centrado */
#loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255,255,255,0.9);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    transition: opacity 0.5s ease;
}

/* Contenedor del loader */
.loader-content {
    display: flex;
    align-items: center;
    gap: clamp(10px, 4vw, 40px);
    flex-wrap: wrap;
    text-align: center;
}

/* Balón de fútbol animado */
.ball {
    width: clamp(60px, 20vw, 140px);
    height: clamp(60px, 20vw, 140px);
    background-image: url('images/futbol.png');
    background-size: cover;
    background-position: center;
    animation: flip 1s linear infinite;
}

/* Animación de rotación */
@keyframes flip {
    0% { transform: rotateY(0deg); }
    50% { transform: rotateY(180deg); }
    100% { transform: rotateY(360deg); }
}

/* Texto DUREZA */
.loader-text {
    font-size: clamp(2rem, 10vw, 8rem);
    font-weight: bold;
    color: #000000;
    letter-spacing: 2px;
    animation: pulse 1.5s infinite;
}

/* Animación de pulso */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
}

/* RESPONSIVE EXTRA */

/* Pantallas muy pequeñas (celulares vertical) */
@media (max-width: 480px) {
    .loader-content {
        flex-direction: column;
        gap: 15px;
    }
    .loader-text {
        letter-spacing: 1px;
    }
}

</style>

<div id="loader">
    <div class="loader-content">
        <div class="ball"></div>
        <div class="loader-text">DUREZA</div>
    </div>
</div>

<script>
// Mostrar loader al cargar la página
window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    setTimeout(() => {
        loader.style.opacity = 0;
        setTimeout(() => loader.style.display = 'none', 500);
    }, 1000); // Ajusta el tiempo que quieres mostrarlo
});

// Opcional: mostrar loader al navegar a otro enlace
document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', e => {
        const href = link.getAttribute('href');
        if(href && !href.startsWith('#') && !href.startsWith('javascript')) {
            e.preventDefault();
            document.getElementById('loader').style.display = 'flex';
            setTimeout(() => { window.location = href; }, 100);
        }
    });
});
</script>


<!-- Barra superior -->
<div class="top-bar">
    <div>
      <i class="fab fa-whatsapp"></i>
      <span>Comunícate con un experto</span>
    </div>
    <div>
      <i class="fas fa-phone"></i>
      <span>350 702 56 43</span>
    </div>
  </div>

  <!-- Barra de navegación -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
      <!-- Logo -->
      <a class="navbar-brand" href="index.php">
        <img src="images/logo.jpeg" alt="Logos">
      </a>
      <!-- Botón del menú para móviles -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- Menú -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="definiciones.php">Quienes somos</a></li>
          <li class="nav-item"><a class="nav-link" href="servicios.php">Servicios</a></li>
          <li class="nav-item"><a class="nav-link" href="polprivdureza.php">Politica de privacidad</a></li>
          <!-- Submenú Uniformes -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="uniformesDropdown" role="button" data-toggle="dropdown" aria-expanded="false">
              Deportes
            </a>
<?php
$sql = mysqli_query($conn, "SELECT * FROM deportes");

?>   
            <div class="dropdown-menu" aria-labelledby="uniformesDropdown">
             <?php
             while ($row = mysqli_fetch_assoc($sql)) {
             ?>
             <a class="dropdown-item" href="catalogo.php?deporte=<?php echo $row['id'] ?>"><?php echo $row['deporte'] ?></a>
              <?php
             }
              ?>
              
            </div>
          </li>
          <!-- Submenú Artículos -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="articulos.php" id="articulosDropdown" role="button" data-toggle="dropdown" aria-expanded="false">
              Artículos
            </a>
            <div class="dropdown-menu" aria-labelledby="articulosDropdown">
              
              
              <a class="dropdown-item" href="entrada_tienda.php">Almacen Virtual</a>
            </div>
          </li>
                  
          <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
        </ul>
      </div>
    </div>
  </nav>
  
  ...

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<!-- PWA Service Worker -->
<script>

if ('serviceWorker' in navigator) {

window.addEventListener('load', () => {

navigator.serviceWorker.register('/service-worker.js')

.then(reg => console.log("Service Worker registrado"))

.catch(err => console.log("Error registrando SW", err));

});

}

</script>


 