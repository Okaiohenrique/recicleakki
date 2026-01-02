// chat.js - Sistema de Chat para Usuário
class UserChat {
  constructor() {
    this.userId = null;
    this.refreshInterval = null;
  }

  init(userId) {
    this.userId = userId;
    console.log("💬 Chat do usuário inicializado. User ID:", userId);

    this.bindEvents();
    this.loadMessages();
    this.startAutoRefresh();
  }

  bindEvents() {
    // Botão de refresh
    const btnRefresh = document.getElementById("btnRefresh");
    if (btnRefresh) {
      btnRefresh.addEventListener("click", () => {
        this.loadMessages();
      });
    }

    // Envio de mensagem
    const chatForm = document.getElementById("chatForm");
    if (chatForm) {
      chatForm.addEventListener("submit", (e) => {
        e.preventDefault();
        this.sendMessage();
      });
    }

    // Tecla Enter para enviar
    const msgInput = document.getElementById("msgInput");
    if (msgInput) {
      msgInput.addEventListener("keypress", (e) => {
        if (e.key === "Enter" && !e.shiftKey) {
          e.preventDefault();
          this.sendMessage();
        }
      });
    }
  }

  // ========== FUNÇÕES PRINCIPAIS ==========

  async loadMessages() {
    try {
      console.log("🔄 Carregando mensagens para user:", this.userId);

      // Remove loading indicator se existir
      this.removeLoadingIndicator();

      const response = await fetch(
        `../api/get_messages.php?user_id=${this.userId}`,
        {
          credentials: "same-origin", // Importante para enviar a sessão
        },
      );

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const data = await response.json();
      console.log("📊 Mensagens recebidas:", data);

      if (data.success) {
        this.displayMessages(data.mensagens);
        this.markAsRead(); // Marca como lido ao carregar
        this.updateUnreadBadge(0); // Zera badge após carregar
      } else {
        this.showError(
          "Erro ao carregar mensagens: " + (data.error || "Erro desconhecido"),
        );
      }
    } catch (error) {
      console.error("💥 Erro ao carregar mensagens:", error);
      this.showError("Erro de conexão ao carregar mensagens");
    }
  }

  removeLoadingIndicator() {
    const loading = document.querySelector(".loading-messages");
    if (loading) {
      loading.remove();
    }
  }

  displayMessages(mensagens) {
    const chatBox = document.getElementById("chatBox");

    if (!chatBox) {
      console.error("Elemento chatBox não encontrado!");
      return;
    }

    if (!mensagens || mensagens.length === 0) {
      chatBox.innerHTML = `
                <div class="no-messages">
                    <i class="fas fa-comment-dots"></i>
                    <h3>Nenhuma mensagem ainda</h3>
                    <p>Inicie uma conversa com nosso suporte! 👋</p>
                    <div style="margin-top: 20px; font-size: 0.9rem; color: #6b7280;">
                        <i class="fas fa-lightbulb" style="color: #f59e0b; margin-right: 5px;"></i>
                        Digite sua dúvida ou problema abaixo
                    </div>
                </div>
            `;
      return;
    }

    chatBox.innerHTML = "";

    mensagens.forEach((msg) => {
      const messageElement = this.createMessageElement(msg);
      chatBox.appendChild(messageElement);
    });

    // Scroll para a última mensagem
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  createMessageElement(msg) {
    const isUser = msg.tipo === "user" || msg.admin_id === null;
    const messageDiv = document.createElement("div");
    messageDiv.className = `message ${isUser ? "user" : "admin"}`;

    const time = new Date(msg.enviado_em).toLocaleTimeString("pt-BR", {
      hour: "2-digit",
      minute: "2-digit",
      hour12: false,
    });

    messageDiv.innerHTML = `
            <div class="message-content">${this.escapeHtml(msg.mensagem)}</div>
            <div class="message-time">${time}</div>
        `;

    return messageDiv;
  }

  async sendMessage() {
    const messageInput = document.getElementById("msgInput");
    if (!messageInput) {
      console.error("Campo de mensagem não encontrado!");
      return;
    }

    const message = messageInput.value.trim();

    if (!message) {
      return;
    }

    try {
      // FEEDBACK VISUAL
      const submitBtn = document.querySelector(
        '#chatForm button[type="submit"]',
      );
      const originalText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
      submitBtn.disabled = true;

      // ENVIA APENAS A MENSAGEM (o user_id vem da sessão no PHP)
      const formData = new FormData();
      formData.append("mensagem", message);

      console.log("📤 Usuário enviando mensagem:", message);

      // Adiciona feedback visual da mensagem
      this.addMessageToChat(message, true);

      const response = await fetch("../api/send_mensage_user.php", {
        method: "POST",
        body: formData,
        credentials: "same-origin",
      });

      const data = await response.json();
      console.log("📥 Resposta do servidor:", data);

      if (data.success) {
        messageInput.value = "";
        // Foca novamente no input
        messageInput.focus();
        console.log("✅ Mensagem enviada com sucesso!");
      } else {
        this.showError("Erro: " + (data.error || "Erro ao enviar"));
        // Remove a mensagem visual se houve erro
        this.removeLastUserMessage();
      }
    } catch (error) {
      console.error("💥 Erro de conexão:", error);
      this.showError("Erro de conexão");
      this.removeLastUserMessage();
    } finally {
      // RESTAURA O BOTÃO
      const submitBtn = document.querySelector(
        '#chatForm button[type="submit"]',
      );
      if (submitBtn) {
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        submitBtn.disabled = false;
      }
    }
  }

  removeLastUserMessage() {
    const chatBox = document.getElementById("chatBox");
    const userMessages = chatBox.querySelectorAll(".message.user");
    if (userMessages.length > 0) {
      userMessages[userMessages.length - 1].remove();
    }
  }

  addMessageToChat(message, isUser = true) {
    const chatBox = document.getElementById("chatBox");
    if (!chatBox) return;

    // Remove "nenhuma mensagem" se existir
    const noMessages = chatBox.querySelector(".no-messages");
    if (noMessages) {
      noMessages.remove();
    }

    const now = new Date();
    const timeString =
      now.getHours().toString().padStart(2, "0") +
      ":" +
      now.getMinutes().toString().padStart(2, "0");

    const messageElement = document.createElement("div");
    messageElement.className = `message ${isUser ? "user" : "admin"}`;
    messageElement.innerHTML = `
            <div class="message-content">${this.escapeHtml(message)}</div>
            <div class="message-time">${timeString}</div>
        `;

    chatBox.appendChild(messageElement);
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  async markAsRead() {
    try {
      const formData = new FormData();
      formData.append("user_id", this.userId);

      await fetch("../api/mark_read.php", {
        method: "POST",
        body: formData,
        credentials: "same-origin",
      });

      this.updateUnreadBadge(0);
    } catch (error) {
      console.error("Erro ao marcar como lido:", error);
    }
  }

  updateUnreadBadge(count) {
    const badge = document.querySelector(".unread-badge");
    if (badge) {
      if (count > 0) {
        badge.textContent = count + " não lidas";
        badge.style.display = "inline-block";
      } else {
        badge.style.display = "none";
      }
    }
  }

  // ========== FUNÇÕES AUXILIARES ==========

  startAutoRefresh() {
    // Atualiza mensagens a cada 10 segundos
    this.refreshInterval = setInterval(() => {
      this.loadMessages();
    }, 10000);
  }

  escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
  }

  showError(message) {
    console.error("Erro do chat:", message);
    // Pode usar um toast ou alert mais amigável
    alert("Erro: " + message);
  }

  destroy() {
    if (this.refreshInterval) {
      clearInterval(this.refreshInterval);
    }
  }
}

// Instância global
window.userChat = new UserChat();
