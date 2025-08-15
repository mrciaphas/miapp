(function() {
  // Crear botón flotante
  const button = document.createElement('button');
  button.className = 'chatbot-button';
    button.innerHTML = '<img src="imagen/asistente.jpg" alt="Bot" style="width:80px; height:80px; border-radius: 50%;">';
  // Crear contenedor del chatbot
  const container = document.createElement('div');
  container.className = 'chat-container';
  container.innerHTML = `
    <div class="chat-header">
     🍥 Asistente Virtual
      <button id="close-chat">✖</button>
    </div>
    <div id="chat-box" class="chat-box">
      <div class="message-container">
        <div class="avatar avatar-bot"></div>
        <div class="message bot">🍜 Bienvenido. ¿En qué puedo ayudarte hoy?</div>
      </div>
    </div>
    <div class="input-container">
      <input type="text" id="user-input" class="chat-input" placeholder="Escribe tu mensaje...">
      <button class="send-btn" id="send-btn">Enviar</button>
    </div>
  `;

  document.body.appendChild(button);
  document.body.appendChild(container);

  // Mostrar/ocultar chat
  button.addEventListener('click', () => {
    container.style.display = 'flex';
    document.getElementById('user-input').focus();
  });
  container.querySelector('#close-chat').addEventListener('click', () => {
    container.style.display = 'none';
  });

  // Crear elementos de mensaje
  function createMessageElement(text, sender) {
    const containerMsg = document.createElement('div');
    containerMsg.className = 'message-container';

    const avatar = document.createElement('div');
    avatar.className = 'avatar ' + (sender === 'bot' ? 'avatar-bot' : 'avatar-user');

    const message = document.createElement('div');
    message.className = 'message ' + sender;

    containerMsg.appendChild(avatar);
    containerMsg.appendChild(message);

    if (sender === 'bot') {
      typeWriterEffect(text, message);
    } else {
      message.textContent = text;
    }

    return containerMsg;
  }

  // Efecto máquina de escribir para mensajes bot
  function typeWriterEffect(text, element) {
    let i = 0;
    const interval = setInterval(() => {
      element.textContent = text.slice(0, i) + '█';
      i++;
      if (i > text.length) {
        clearInterval(interval);
        element.textContent = text;
      }
    }, 30);
  }

  // Enviar mensaje al backend
  function sendMessage() {
    const input = document.getElementById('user-input');
    const message = input.value.trim();
    if (message === '') return;

    const chatBox = document.getElementById('chat-box');
    chatBox.appendChild(createMessageElement(message, 'user'));
    input.value = '';
    chatBox.scrollTop = chatBox.scrollHeight;

    fetch('chatbot.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ message })
    })
    .then(response => response.json())
    .then(data => {
      // Ajusta según la estructura JSON de tu respuesta
      if (data.error) {
        chatBox.appendChild(createMessageElement("Error: " + data.error, 'bot'));
      } else if (data.candidates && data.candidates.length > 0) {
        const botMessage = data.candidates[0].content.parts[0].text || "Sin respuesta.";
        chatBox.appendChild(createMessageElement(botMessage, 'bot'));
      } else {
        chatBox.appendChild(createMessageElement("Respuesta inesperada.", 'bot'));
      }
      chatBox.scrollTop = chatBox.scrollHeight;
    })
    .catch(error => {
      console.error('Error:', error);
      chatBox.appendChild(createMessageElement("Error en la comunicación con el servidor.", 'bot'));
      chatBox.scrollTop = chatBox.scrollHeight;
    });
  }

  // Eventos enviar
  document.addEventListener('click', (e) => {
    if (e.target.id === 'send-btn') sendMessage();
  });
  document.addEventListener('keypress', (e) => {
    if (e.key === 'Enter' && document.activeElement.id === 'user-input') {
      sendMessage();
    }
  });

  // Ocultar chat al iniciar
  container.style.display = 'none';
})();
