<?php
include('header.php');
include('conexion.php'); // Conexión a la DB

// 1. OBTENER PRENDAS ALEATORIAS PARA CARRUSEL Y MÁS VENDIDOS
$prendas_aleatorias = [];
$sql = "SELECT id, nombre, imagen FROM prendas WHERE imagen IS NOT NULL AND imagen != '' ORDER BY RAND() LIMIT 7";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $prendas_aleatorias[] = $row;
    }
}

// Dividir para carrusel y más vendidos
$carousel_prendas = array_slice($prendas_aleatorias, 0, 3);
$bestseller_prendas = array_slice($prendas_aleatorias, 3, 4);

// 2. OBTENER PRENDAS PARA "UNIFORMES REALIZADOS"
$realizados_prendas = [];
$sql_realizados = "SELECT id, nombre, imagen FROM prendas WHERE imagen IS NOT NULL AND imagen != '' ORDER BY RAND() LIMIT 12";
$result_realizados = mysqli_query($conn, $sql_realizados);
if ($result_realizados) {
    while ($row = mysqli_fetch_assoc($result_realizados)) {
        $realizados_prendas[] = $row;
    }
}
// Dividir en grupos de 6 para el carrusel
$realizados_slides = array_chunk($realizados_prendas, 6);
?>
<style>
    /* --- General & Colors --- */
    body {
        background-color: #ffffff; /* White base background */
        color: #333;
        overflow-x: hidden; /* Prevent horizontal scrollbars */
    }
    .bg-soft-grey { background-color: #f8f9fa; } /* Bootstrap's light grey for alternating sections */
    .bg-white { background-color: #ffffff; }

    /* --- Section Styling --- */
    .full-width-section {
        width: 100%;
        padding: 80px 15px;
    }
    .section-content {
        max-width: 1200px;
        margin: 0 auto;
    }
    .section-title {
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 20px;
        font-size: 2.5rem;
        letter-spacing: 2px;
        color: #C8A189; /* Title color as requested */
    }
    .underline {
        width: 100px;
        height: 4px;
        background-color: #C8A189;
        margin: 0 auto 40px auto;
    }

    /* --- Curtain/Reveal Effect --- */
    .reveal-section {
        opacity: 0;
        transition: opacity 1.2s ease-out, transform 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        will-change: opacity, transform;
    }
    /* Directional variations */
    .reveal-up { transform: translateY(80px); }
    .reveal-left { transform: translateX(-100px); }
    .reveal-right { transform: translateX(100px); }
    .reveal-zoom { transform: scale(0.9); }

    /* Visible state - resets transforms */
    .reveal-section.is-visible {
        opacity: 1;
        transform: none;
    }

    /* --- Component-specific styles --- */
    #main-carousel .carousel-inner img {
      height: 600px;
      object-fit: cover;
      filter: brightness(0.7);
    }
    #main-carousel .carousel-caption {
        bottom: 40%;
    }
    #main-carousel .carousel-caption h5 {
        font-size: 3.5rem;
        font-weight: bold;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
    }

    .deportes-card .card-body {
        height: 400px;
        background-size: cover;
        background-position: center;
        transition: transform 0.5s ease;
        border-radius: .25rem .25rem 0 0;
    }
    .deportes-card:hover .card-body {
        transform: scale(1.05);
    }
    .deportes-card .card-footer {
        background: rgba(0,0,0,0.6);
        color: white;
        transition: 0.5s;
    }
     .deportes-card:hover .card-footer {
        background: rgba(0,0,0,0.9);
        color: #C8A189;
    }

    .articulos-card, .mas-vendidos-card {
        border: none;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 8px 16px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .articulos-card:hover, .mas-vendidos-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }
    .articulos-card img { height: 280px; object-fit: cover; }
    .mas-vendidos-card img { height: 320px; object-fit: cover; }

    .realizados-card img {
        height: 180px;
        width: 180px;
        object-fit: cover;
        border-radius: 8px;
        transition: transform 0.3s ease, filter 0.3s ease;
    }
    .realizados-card:hover img {
        transform: scale(1.05);
        filter: brightness(0.8);
    }
    #carouselRealizados .carousel-control-prev-icon,
    #carouselRealizados .carousel-control-next-icon {
        background-color: rgba(0,0,0,0.3);
        border-radius: 50%;
        padding: 20px;
    }
</style>

<body>

  <!-- Main Carousel -->
  <?php if (count($carousel_prendas) >= 3): ?>
  <div id="main-carousel" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
      <?php foreach ($carousel_prendas as $index => $prenda): ?>
      <li data-target="#main-carousel" data-slide-to="<?php echo $index; ?>" class="<?php echo $index == 0 ? 'active' : ''; ?>"></li>
      <?php endforeach; ?>
    </ol>
    <div class="carousel-inner">
      <?php foreach ($carousel_prendas as $index => $prenda): ?>
      <div class="carousel-item <?php echo $index == 0 ? 'active' : ''; ?>">
        <img src="<?php echo htmlspecialchars($prenda['imagen']); ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($prenda['nombre']); ?>">
        <div class="carousel-caption d-none d-md-block">
          <h5><?php echo htmlspecialchars($prenda['nombre']); ?></h5>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <a class="carousel-control-prev" href="#main-carousel" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Anterior</span>
    </a>
    <a class="carousel-control-next" href="#main-carousel" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Siguiente</span>
    </a>
  </div>
  <?php endif; ?>

  <!-- Uniformes Deportivos Section -->
  <div class="full-width-section bg-soft-grey reveal-section reveal-left">
    <div class="section-content text-center">
      <h2 class="section-title">Uniformes Deportivos</h2>
      <div class="underline"></div>
      <p class="lead mb-5">Contamos con el más amplio catálogo de uniformes deportivos, desde diseños clásicos hasta los más innovadores.</p>
      <div class="row">
        <!-- Card Fútbol -->
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card deportes-card" id="cardFutbol">
            <div class="card-body" style="background-image: url('images/futbol1.jpg');"></div>
            <div class="card-footer text-center"><h5>FÚTBOL</h5></div>
          </div>
        </div>
        <!-- Card Básquetbol -->
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card deportes-card" id="cardBasquet">
            <div class="card-body" style="background-image: url('images/basquet1.jpg');"></div>
            <div class="card-footer text-center"><h5>BÁSQUETBOL</h5></div>
          </div>
        </div>
        <!-- Card Voleibol -->
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card deportes-card" id="cardVoleibol">
            <div class="card-body" style="background-image: url('images/voley1.jpg');"></div>
            <div class="card-footer text-center"><h5>VOLEIBOL</h5></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Artículos Section -->
  <div class="full-width-section bg-white reveal-section reveal-right">
    <div class="section-content text-center">
      <h2 class="section-title">Artículos</h2>
      <div class="underline"></div>
      <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card articulos-card">
            <img src="images/ginmasio.jpg" class="card-img-top" alt="Gimnasio">
            <div class="card-body"><h5 class="card-title">Gimnasio</h5></div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card articulos-card">
            <img src="images/box.jpg" class="card-img-top" alt="Box">
            <div class="card-body"><h5 class="card-title">Box</h5></div>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
          <div class="card articulos-card">
            <img src="images/entrenamiento.jpg" class="card-img-top" alt="Entrenamiento">
            <div class="card-body"><h5 class="card-title">Entrenamiento</h5></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Los Más Vendidos Section -->
  <div class="full-width-section bg-soft-grey reveal-section reveal-up">
    <div class="section-content text-center">
      <h2 class="section-title">Los Más Vendidos</h2>
      <div class="underline"></div>
      <div class="row">
        <?php if (count($bestseller_prendas) > 0): ?>
          <?php foreach ($bestseller_prendas as $prenda): ?>
          <div class="col-lg-3 col-md-6 mb-4">
            <div class="card mas-vendidos-card bg-white">
              <a href="detalle_uniforme.php?id=<?php echo $prenda['id']; ?>">
                <img src="<?php echo htmlspecialchars($prenda['imagen']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($prenda['nombre']); ?>">
              </a>
              <div class="card-body text-center">
                <h5 class="card-title">
                  <a href="detalle_uniforme.php?id=<?php echo $prenda['id']; ?>" class="text-dark"><?php echo htmlspecialchars($prenda['nombre']); ?></a>
                </h5>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center col-12">No hay productos para mostrar.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Uniformes Realizados Section -->
  <div class="full-width-section bg-white reveal-section reveal-zoom">
    <div class="section-content text-center">
      <h2 class="section-title">Uniformes Realizados</h2>
      <div class="underline"></div>
      <p class="lead mb-5">Conoce algunos de los uniformes que hemos realizado.</p>
      <?php if (count($realizados_slides) > 0): ?>
      <div id="carouselRealizados" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <?php foreach ($realizados_slides as $index => $slide_prendas): ?>
          <div class="carousel-item <?php echo $index == 0 ? 'active' : ''; ?>">
            <div class="d-flex flex-wrap justify-content-center">
              <?php foreach ($slide_prendas as $prenda): ?>
              <div class="realizados-card m-2">
                <a href="detalle_uniforme.php?id=<?php echo $prenda['id']; ?>">
                  <img src="<?php echo htmlspecialchars($prenda['imagen']); ?>" alt="<?php echo htmlspecialchars($prenda['nombre']); ?>">
                </a>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <a class="carousel-control-prev" href="#carouselRealizados" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Anterior</span>
        </a>
        <a class="carousel-control-next" href="#carouselRealizados" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Siguiente</span>
        </a>
      </div>
      <?php else: ?>
      <p>No hay uniformes realizados para mostrar.</p>
      <?php endif; ?>
    </div>
  </div>

  <?php include('footer.php'); ?>

  <script>
    // Image slider for sport type cards
    const sportCards = [
      { id: "cardFutbol", images: ["images/futbol1.jpg", "images/futbol2.jpg", "images/futbol3.jpg"], index: 0 },
      { id: "cardBasquet", images: ["images/basquet1.jpg", "images/basquet2.jpg", "images/basquet3.jpg"], index: 0 },
      { id: "cardVoleibol", images: ["images/voley1.jpg", "images/voley2.jpg", "images/voley3.jpg"], index: 0 }
    ];
    sportCards.forEach(card => {
      const body = document.querySelector(`#${card.id} .card-body`);
      if (body) {
        body.style.backgroundImage = `url(${card.images[0]})`;
        setInterval(() => {
          card.index = (card.index + 1) % card.images.length;
          body.style.backgroundImage = `url(${card.images[card.index]})`;
        }, 3000);
      }
    });

    // Curtain/Reveal effect on scroll
    document.addEventListener("DOMContentLoaded", () => {
        const sections = document.querySelectorAll('.reveal-section');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        }, {
            root: null,
            threshold: 0.1
        });
        sections.forEach(section => {
            observer.observe(section);
        });
    });
  </script>
  
  <script>
if ("serviceWorker" in navigator) {
  window.addEventListener("load", function() {
    navigator.serviceWorker.register("/service-worker.js")
      .then(function(registration) {
        console.log("Service Worker registrado:", registration.scope);
      })
      .catch(function(error) {
        console.log("Error registrando Service Worker:", error);
      });
  });
}
</script>
</body>
</html>
