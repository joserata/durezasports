<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Chat Profesional Embebido</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: sans-serif;
      background: #f4f4f4;
    }

    .menu-flotante {
      position: fixed;
      right: 20px;
      bottom: 60px;
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 10px;
      z-index: 1000;
    }

    .boton-flotante {
      display: flex;
      align-items: center;
      background-color: #333;
      padding: 8px 12px;
      border-radius: 30px;
      text-decoration: none;
      color: white;
      cursor: pointer;
    }

    .boton-flotante:hover {
      background-color: #444;
    }

    .boton-flotante i {
      background: white;
      color: orange;
      border-radius: 50%;
      padding: 10px;
      font-size: 16px;
      margin-right: 10px;
    }

    .boton-toggle {
      background: #333;
      color: orange;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    .oculto {
      display: none;
    }

    #chatContainer {
      position: fixed;
      bottom: 120px;
      right: 20px;
      width: 360px;
      height: 500px;
      background: white;
      border: 2px solid #ccc;
      border-radius: 10px;
      display: none;
      flex-direction: column;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0,0,0,0.4);
      z-index: 1000;
    }

    #chatHeader {
      background: #222;
      color: white;
      padding: 10px;
      text-align: center;
      font-weight: bold;
      position: relative;
    }

    #chatHeader .cerrar-chat {
      position: absolute;
      right: 10px;
      top: 8px;
      color: #fff;
      cursor: pointer;
      font-size: 18px;
    }

    #chatMessages {
      flex: 1;
      padding: 10px;
      overflow-y: auto;
      background: #f9f9f9;
    }

    #chatMessages .user {
      text-align: right;
      color: #222;
      margin: 5px 0;
    }

    #chatMessages .bot {
      text-align: left;
      color: #555;
      margin: 5px 0;
    }

    #chatForm {
      display: flex;
      border-top: 1px solid #ccc;
    }

    #chatInput {
      flex: 1;
      padding: 10px;
      border: none;
      outline: none;
    }

    #sendBtn {
      background: orange;
      color: white;
      border: none;
      padding: 10px 15px;
      cursor: pointer;
    }

    #endChatBtn {
      background: #dc3545;
      color: white;
      border: none;
      width: 100%;
      padding: 10px;
      cursor: pointer;
      font-weight: bold;
      border-top: 1px solid #ccc;
    }

    #endChatBtn:hover {
      background: #c82333;
    }
  </style>
</head>
<body>

<div class="menu-flotante" id="menuFlotante">
  <div class="boton-flotante" onclick="alert('Ir a puntos de atención')">
    <i class="fas fa-map-marker-alt"></i><span>Puntos de atención</span>
  </div>
  <div class="boton-flotante" onclick="mostrarChat()">
    <i class="fas fa-comments"></i><span>Chat en línea</span>
  </div>
  <a href="https://wa.me/123456789" target="_blank" class="boton-flotante">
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
    fetch("procesar_mensaje.php", {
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

</body>
</html>
