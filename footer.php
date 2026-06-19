<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Chat Profesional Embebido..en construccion...</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/chat.css">
</head>
</main>
    <!-- Chatbot original en la esquina inferior derecha -->
<div class="menu-flotante" id="menuFlotante">
  <div class="boton-flotante" onclick="alert('Ir a puntos de atención')">
    <i class="fas fa-map-marker-alt"></i><span>Puntos de atención</span>
  </div>
  <div class="boton-flotante" onclick="mostrarChat()">
    <i class="fas fa-comments"></i><span>Chat en línea</span>
  </div>
 <a href="https://wa.me/573507025643" target="_blank" class="boton-flotante">
  <i class="fab fa-whatsapp"></i><span>Hablemos por WhatsApp</span>
</a>

  <div class="boton-toggle" onclick="toggleMenu()">
    <i class="fas fa-chevron-down"></i>
  </div>
</div>

<!-- Chat embebido directamente -->
<div id="chatContainer">
  <div id="chatHeader">
    Asistente Virtual
    <span class="cerrar-chat" onclick="cerrarChat()">&times;</span>
  </div>
  <div id="chatMessages"></div>
  <form id="chatForm" onsubmit="enviarMensaje(); return false;">
    <input type="text" id="chatInput" placeholder="Escribe tu mensaje..." autocomplete="off">
    <button type="submit" id="sendBtn">Enviar</button>
  </form>
  <button id="endChatBtn" onclick="terminarChat()">Terminar Chat</button>
</div>

<script>
// Counter animation
const counters = document.querySelectorAll('.counter-number');
const speed = 200; // The lower the slower

const animateCounter = (counter) => {
    const target = +counter.getAttribute('data-target');
    const updateCount = () => {
        const count = +counter.innerText;
        const inc = target / speed;
        if (count < target) {
            counter.innerText = Math.ceil(count + inc);
            setTimeout(updateCount, 1);
        } else {
            counter.innerText = target;
        }
    };
    updateCount();
};

// Intersection Observer to start animation when visible
const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.5 // Trigger when 50% of the element is visible
};

const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            animateCounter(entry.target);
            observer.unobserve(entry.target); 
        }
    });
}, observerOptions);

counters.forEach(counter => {
    observer.observe(counter);
});

  function toggleMenu() {
    const botones = document.querySelectorAll(".boton-flotante:not(:last-child)");
    botones.forEach(boton => boton.classList.toggle("oculto"));
    const icon = document.querySelector(".boton-toggle i");
    icon.classList.toggle("fa-chevron-down");
    icon.classList.toggle("fa-chevron-up");
  }

  function mostrarChat() {
    const chatBox = document.getElementById("chatContainer");
    chatBox.style.display = chatBox.style.display === "none" ? "flex" : "none";
  }

  function cerrarChat() {
    document.getElementById("chatContainer").style.display = "none";
  }

  function terminarChat() {
    if (confirm("¿Deseas terminar el chat?")) {
      document.getElementById("chatMessages").innerHTML = "";
      cerrarChat();
    }
  }

  function enviarMensaje() {
    const input = document.getElementById("chatInput");
    const mensaje = input.value.trim();
    if (mensaje === "") return;

    const chatMessages = document.getElementById("chatMessages");

    // Mostrar mensaje del usuario
    chatMessages.innerHTML += `<div class="user"><b>Tú:</b> ${mensaje}</div>`;
    input.value = "";
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Enviar al servidor con fetch/AJAX
    fetch("chabot/procesar_mensaje.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "mensaje=" + encodeURIComponent(mensaje)
    })
    .then(response => response.text())
    .then(data => {
      chatMessages.innerHTML += `<div class="bot"><b>Bot:</b> ${data}</div>`;
      chatMessages.scrollTop = chatMessages.scrollHeight;
    });
  }
</script>
<footer class="bg-dark text-white py-5 mt-5">
  <div class="container">
    <div class="row">
      <div class="col-md-3">
        <h5>Dureza Sports</h5>
        <ul class="list-unstyled">
          <li><a href="/inicio" class="text-white">Inicio</a></li>
          <li><a href="/uniformes" class="text-white">Uniformes</a></li>
          <li><a href="/articulos" class="text-white">Artículos</a></li>
         
        </ul>
      </div>
      <div class="col-md-3">
        <h5>Categorías</h5>
        <ul class="list-unstyled">
          <li><a href="/galeria-uniformes" class="text-white">Galería Uniformes</a></li>
          
          <li><a href="/productos/futbol" class="text-white">Futbol</a></li>
          <li><a href="/productos/basquetbol" class="text-white">Básquetbol</a></li>
          <li><a href="/productos/voleibol" class="text-white">Voleibol</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h5>Servicios</h5>
        <ul class="list-unstyled">
          <li><a href="/gimnasio" class="text-white">Gimnasio</a></li>
          <li><a href="/box" class="text-white">Box</a></li>
          <li><a href="/entrenamiento" class="text-white">Entrenamiento</a></li>
          
        </ul>
      </div>
      <div class="col-md-3">
        <h5>Redes Sociales</h5>
        <ul class="list-unstyled d-flex justify-content-start">
          <li class="me-3"><a href="https://www.facebook.com" target="_blank" class="text-white"><i class="fab fa-facebook-f"></i></a></li>
          <li class="me-3"><a href="https://www.instagram.com" target="_blank" class="text-white"><i class="fab fa-instagram"></i></a></li>
          <li class="me-3"><a href="https://www.youtube.com" target="_blank" class="text-white"><i class="fab fa-youtube"></i></a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>


<script>
  tinymce.init({
    selector: 'textarea.tinymce-editor', 
    plugins: 'advlist autolink lists link image charmap print preview anchor',
    toolbar_mode: 'floating',
    toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
    content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
  });
</script>
<!-- Add the Font Awesome CDN for the icons -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>



  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Bootstrap y Font Awesome JS -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
