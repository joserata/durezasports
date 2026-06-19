<?php
include 'conexion.php'; // Incluye el archivo de conexión a la base de datos
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Deportiva CIO</title>
  <!-- Bootstrap CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .top-bar {
      background-color: #000;
      color: #fff;
      padding: 10px 20px;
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
    .card-img-top {
            object-fit: cover;
            height: 200px;
        }
        .button-small {
            display: inline-block;
            padding: 5px 10px;
            background-color: black;
            color: white;
            font-weight: bold;
            border-radius: 3px;
            text-decoration: none;
            transition: background-color 0.3s;
            text-align: left;
        }
        .button-small:hover {
            background-color: red;
        }
        .card-body {
            text-align: center;
        }
        .card-footer {
            text-align: left;
        }
        .card:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
  </style>
</head>
 <!-- Barra superior -->
 <div class="top-bar">
    <div>
      <i class="fab fa-whatsapp"></i>
      <span>Comunícate con un experto</span>
    </div>
    <div>
      <i class="fas fa-phone"></i>
      <span>67866557999</span>
    </div>
  </div>
   <!-- Barra de navegación -->
   <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
      <!-- Logo -->
      <a class="navbar-brand" href="index.php">
        <img src="logo.png" alt="Logo">
      </a>
      <!-- Botón del menú para móviles -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- Menú -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a class="nav-link" href="#">Inicio</a></li>
          <!-- Submenú Uniformes -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="uniformesDropdown" role="button" data-toggle="dropdown" aria-expanded="false">
              Uniformes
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
            <a class="nav-link dropdown-toggle" href="#" id="articulosDropdown" role="button" data-toggle="dropdown" aria-expanded="false">
              Artículos
            </a>
            <div class="dropdown-menu" aria-labelledby="articulosDropdown">
              <a class="dropdown-item" href="#">Gimnasio</a>
              <a class="dropdown-item" href="#">Box</a>
              <a class="dropdown-item" href="#">Entrenamiento</a>
            </div>
          </li>
          <li class="nav-item"><a class="nav-link" href="#">Servicios</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Nosotros</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contacto</a></li>
        </ul>
      </div>
    </div>
  </nav>
 