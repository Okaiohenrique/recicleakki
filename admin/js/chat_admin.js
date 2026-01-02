// chat_admin.js - Sistema de Chat Completo
class ChatSystem {
  constructor() {
    this.adminId = null;
    this.currentUserId = null;
    this.currentUserName = null;
    this.refreshInterval = null;
  }

  init(adminId) {
    this.adminId = adminId;
    console.log("Sistema de Chat inicializado para admin:", adminId);

    this.bindEvents();
    this.loadConversations();
    this.startAutoRefresh();
  }

  bindEvents() {
    // Botão de refresh
    document.getElementById("btnRefresh")?.addEventListener("click", () => {
      this.loadConversations();
    });

    // Busca de conversas
    document
      .getElementById("searchConversations")
      ?.addEventListener("input", (e) => {
        this.handleSearch(e.target.value);
      });

    // Envio de mensagem
    document.getElementById("chatForm")?.addEventListener("submit", (e) => {
      e.preventDefault();
      this.sendMessage();
    });

    // Tecla Enter para enviar
    document.getElementById("msgInput")?.addEventListener("keypress", (e) => {
      if (e.key === "Enter" && !e.shiftKey) {
        e.preventDefault();
        this.sendMessage();
      }
    });

    // Marcar como lido
    document.getElementById("btnMarkRead")?.addEventListener("click", () => {
      if (this.currentUserId) {
        this.markAsRead(this.currentUserId);
      }
    });

    // Delegation para itens de conversa (funciona para itens dinâmicos)
    document.addEventListener("click", (e) => {
      const convItem = e.target.closest(".conv-item");
      if (convItem && !convItem.classList.contains("loading-conversations")) {
        this.selectConversation(convItem);
      }
    });
  }

  // ========== FUNÇÕES PRINCIPAIS ==========

  async loadConversations() {
    try {
      const response = await fetch("../../api/get_conversations.php");
      const data = await response.json();

      if (data.success) {
        this.renderConversations(data.conversas);
      } else {
        this.showError(
          "Erro ao carregar conversas: " + (data.error || "Erro desconhecido"),
        );
      }
    } catch (error) {
      console.error("Erro ao carregar conversas:", error);
      this.showError("Erro de conexão ao carregar conversas");
    }
  }

  renderConversations(conversas) {
    const container = document.getElementById("conversationsList");

    if (!conversas || conversas.length === 0) {
      container.innerHTML = `
              <div class="no-conversations">
                  <i class="fas fa-comment-slash"></i>
                  <p>Nenhum usuário encontrado</p>
              </div>
          `;
      return;
    }

    let html = "";
    conversas.forEach((conv) => {
      const timeAgo = this.formatTimeAgo(conv.ultima_mensagem);
      const cadastroTime = this.formatTimeAgo(conv.data_cadastro);
      const hasMessages = conv.total_mensagens > 0;

      // Ícone baseado no status
      let statusIcon = "fa-user";
      let statusText = "Novo usuário";
      let statusClass = "status-new";

      if (hasMessages) {
        statusIcon = "fa-comments";
        statusText = timeAgo;
        statusClass = "status-active";
      } else if (conv.status === "pendente") {
        statusIcon = "fa-clock";
        statusText = "Pendente";
        statusClass = "status-pending";
      }

      html += `
              <div class="conv-item" data-user-id="${conv.user_id}">
                  <div class="conv-avatar ${statusClass}">
                      ${conv.nome ? conv.nome.charAt(0).toUpperCase() : "U"}
                  </div>
                  <div class="conv-details">
                      <div class="conv-name">${this.escapeHtml(conv.nome)}</div>
                      <div class="conv-email">${this.escapeHtml(conv.email)}</div>
                      <div class="conv-status">
                          <i class="fas ${statusIcon}"></i>
                          ${statusText}
                      </div>
                  </div>
                  ${conv.nao_lidas > 0 ? `<span class="msg-badge">${conv.nao_lidas}</span>` : ""}
                  ${!hasMessages ? `<span class="new-user-badge" title="Usuário sem mensagens">Novo</span>` : ""}
              </div>
          `;
    });

    container.innerHTML = html;
  }

  async selectConversation(convItem) {
    // Remove active de todos
    document.querySelectorAll(".conv-item").forEach((item) => {
      item.classList.remove("active");
    });

    // Adiciona active ao selecionado
    convItem.classList.add("active");

    const userId = convItem.dataset.userId;
    const userName = convItem.querySelector(".conv-name").textContent;

    this.currentUserId = userId;
    this.currentUserName = userName;

    // Atualiza header
    this.updateChatHeader(userName);

    // Mostra formulário e habilita ações
    this.showChatForm();

    // Carrega mensagens
    await this.loadMessages(userId);

    // Marca como lido
    await this.markAsRead(userId);

    // Foca no input
    document.getElementById("msgInput").focus();
  }

  updateChatHeader(userName) {
    document.getElementById("currentChatTitle").textContent = userName;
    document.getElementById("currentChatStatus").textContent = "Online";
    document.getElementById("currentChatStatus").className =
      "chat-status online";
  }

  showChatForm() {
    document.getElementById("chatForm").style.display = "block";
    document.getElementById("destId").value = this.currentUserId;
    document.getElementById("btnMarkRead").disabled = false;
  }

  async loadMessages(userId) {
    const chatBox = document.getElementById("chatBox");

    console.log("🔄 Carregando mensagens para user_id:", userId);

    try {
      chatBox.innerHTML = `
              <div class="loading-messages">
                  <i class="fas fa-spinner fa-spin"></i>
                  <p>Carregando mensagens...</p>
              </div>
          `;

      console.log("📤 Fazendo requisição para get_messages.php");
      const response = await fetch(
        `../../api/get_messages.php?user_id=${userId}`,
      );

      console.log(
        "📥 Resposta recebida. Status:",
        response.status,
        "OK:",
        response.ok,
      );

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      // Verifica se a resposta é JSON válido
      const responseText = await response.text();
      console.log("📄 Resposta bruta:", responseText);

      let data;
      try {
        data = JSON.parse(responseText);
      } catch (parseError) {
        console.error("❌ Erro ao parsear JSON:", parseError);
        throw new Error(
          "Resposta inválida da API: " + responseText.substring(0, 100),
        );
      }

      console.log("📊 Dados parseados:", data);

      if (data.success) {
        console.log(`✅ ${data.mensagens?.length || 0} mensagens carregadas`);
        this.displayMessages(data.mensagens);
      } else {
        console.error("❌ Erro da API:", data.error);
        this.showError(
          "Erro ao carregar mensagens: " + (data.error || "Erro desconhecido"),
        );
      }
    } catch (error) {
      console.error("💥 Erro ao carregar mensagens:", error);
      this.showError("Erro de conexão ao carregar mensagens: " + error.message);

      // Mostra mensagem de erro no chat
      chatBox.innerHTML = `
              <div class="error-message">
                  <i class="fas fa-exclamation-triangle"></i>
                  <h3>Erro ao carregar mensagens</h3>
                  <p>${error.message}</p>
              </div>
          `;
    }
  }
  displayMessages(mensagens) {
    const chatBox = document.getElementById("chatBox");
    console.log("🎨 Renderizando mensagens:", mensagens);

    if (!mensagens || mensagens.length === 0) {
      chatBox.innerHTML = `
              <div class="no-messages">
                  <i class="fas fa-comment-dots"></i>
                  <h3>Nenhuma mensagem ainda</h3>
                  <p>Seja o primeiro a iniciar esta conversa! 👋</p>
                  <div style="margin-top: 20px; font-size: 0.9rem; color: #6b7280;">
                      <i class="fas fa-lightbulb" style="color: #f59e0b; margin-right: 5px;"></i>
                      Digite uma mensagem abaixo para começar
                  </div>
              </div>
          `;
      return;
    }

    // ✅ CÓDIGO QUE ESTAVA FALTANDO - Limpa o chat e adiciona as mensagens
    chatBox.innerHTML = "";

    mensagens.forEach((msg) => {
      const messageElement = this.createMessageElement(msg);
      chatBox.appendChild(messageElement);
    });

    // Scroll para a última mensagem
    chatBox.scrollTop = chatBox.scrollHeight;
    console.log("✅ Mensagens renderizadas com sucesso");
  }
  createMessageElement(msg) {
    const isAdmin = msg.tipo === "admin";
    const messageDiv = document.createElement("div");
    messageDiv.className = `message ${isAdmin ? "admin" : "user"}`;

    const time = new Date(msg.enviado_em).toLocaleTimeString("pt-BR", {
      hour: "2-digit",
      minute: "2-digit",
    });

    messageDiv.innerHTML = `
            <div class="message-content">${this.escapeHtml(msg.mensagem)}</div>
            <div class="message-time">${time}</div>
        `;

    return messageDiv;
  }

  async sendMessage() {
    const messageInput = document.getElementById("msgInput");
    const message = messageInput.value.trim();

    if (!message || !this.currentUserId) {
      return;
    }

    try {
      const formData = new FormData();
      formData.append("user_id", this.currentUserId);
      formData.append("mensagem", message);

      const response = await fetch("../../api/send_mensage.php", {
        method: "POST",
        body: formData,
      });

      const data = await response.json();

      if (data.success) {
        // Adiciona mensagem ao chat
        this.addMessageToChat(message, true);
        messageInput.value = "";

        // Recarrega conversas para atualizar última mensagem
        this.loadConversations();
      } else {
        this.showError(
          "Erro ao enviar mensagem: " + (data.error || "Erro desconhecido"),
        );
      }
    } catch (error) {
      console.error("Erro ao enviar mensagem:", error);
      this.showError("Erro de conexão ao enviar mensagem");
    }
  }

  addMessageToChat(message, isAdmin = true) {
    const chatBox = document.getElementById("chatBox");
    const now = new Date();
    const timeString =
      now.getHours() +
      ":" +
      (now.getMinutes() < 10 ? "0" : "") +
      now.getMinutes();

    const messageElement = document.createElement("div");
    messageElement.className = `message ${isAdmin ? "admin" : "user"}`;
    messageElement.innerHTML = `
            <div class="message-content">${this.escapeHtml(message)}</div>
            <div class="message-time">${timeString}</div>
        `;

    chatBox.appendChild(messageElement);
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  async markAsRead(userId) {
    try {
      const formData = new FormData();
      formData.append("user_id", userId);

      const response = await fetch("../../api/mark_read.php", {
        method: "POST",
        body: formData,
      });

      const data = await response.json();

      if (data.success) {
        // Remove badge da conversa atual
        const activeConv = document.querySelector(".conv-item.active");
        if (activeConv) {
          const badge = activeConv.querySelector(".msg-badge");
          if (badge) badge.remove();
        }

        // Recarrega conversas para atualizar contadores
        this.loadConversations();
      }
    } catch (error) {
      console.error("Erro ao marcar como lido:", error);
    }
  }

  // ========== FUNÇÕES AUXILIARES ==========

  handleSearch(searchTerm) {
    const items = document.querySelectorAll(".conv-item");
    const term = searchTerm.toLowerCase().trim();

    items.forEach((item) => {
      const name = item.querySelector(".conv-name").textContent.toLowerCase();
      const email = item.querySelector(".conv-email").textContent.toLowerCase();

      if (name.includes(term) || email.includes(term)) {
        item.style.display = "flex";
      } else {
        item.style.display = "none";
      }
    });
  }

  startAutoRefresh() {
    // Atualiza a cada 10 segundos
    this.refreshInterval = setInterval(() => {
      // SEMPRE atualiza a lista de conversas
      this.loadConversations();

      // Se houver uma conversa ativa, atualiza suas mensagens também
      if (this.currentUserId) {
        this.loadMessages(this.currentUserId);
      }
    }, 10000);
  }

  formatTimeAgo(dateString) {
    if (!dateString) return "";

    const date = new Date(dateString);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);

    if (diffMins < 1) return "agora";
    if (diffMins < 60) return `${diffMins} min atrás`;
    if (diffHours < 24) return `${diffHours} h atrás`;
    if (diffDays < 7) return `${diffDays} d atrás`;

    return date.toLocaleDateString("pt-BR");
  }

  escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
  }

  showError(message) {
    console.error("Erro do chat:", message);
    // Use um sistema de notificação mais elaborado no futuro
    alert("Erro: " + message);
  }

  destroy() {
    if (this.refreshInterval) {
      clearInterval(this.refreshInterval);
    }
  }
}

// Instância global
window.chatSystem = new ChatSystem();
