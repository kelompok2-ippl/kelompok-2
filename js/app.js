(() => {
  const SESSION_KEY = 'rasachat_session_id';

  function getSessionId() {
    let id = localStorage.getItem(SESSION_KEY);
    if (!id) {
      id = 'sess_' + Math.random().toString(36).slice(2, 10);
      localStorage.setItem(SESSION_KEY, id);
    }
    return id;
  }

  const sessionId = getSessionId();

  const chatMessages = document.getElementById('chatMessages');
  const quickRepliesBar = document.getElementById('quickRepliesBar');
  const chatForm = document.getElementById('chatForm');
  const messageInput = document.getElementById('messageInput');
  const sendBtn = document.getElementById('sendBtn');
  const resetChatBtn = document.getElementById('resetChatBtn');
  const dbBadge = document.getElementById('dbBadge');

  const intentForm = document.getElementById('intentForm');
  const intentNameInput = document.getElementById('intentName');
  const intentPatternsInput = document.getElementById('intentPatterns');
  const intentResponseInput = document.getElementById('intentResponse');
  const intentQuickRepliesInput = document.getElementById('intentQuickReplies');
  const intentFeedback = document.getElementById('intentFeedback');
  const intentList = document.getElementById('intentList');
  const intentCount = document.getElementById('intentCount');
  const refreshIntentsBtn = document.getElementById('refreshIntentsBtn');

  const sidebar = document.getElementById('sidebar');
  const toggleSidebarBtn = document.getElementById('toggleSidebarBtn');

  function updateDriverBadge(driver) {
    if (driver) {
      dbBadge.textContent = driver;
    }
  }

  function appendMessage({ sender, message, matched_intent = null, confidence = null }) {
    const row = document.createElement('div');
    row.className = `message-row ${sender === 'user' ? 'user' : 'bot'}`;

    const bubble = document.createElement('div');
    bubble.className = 'bubble';
    bubble.textContent = message;
    row.appendChild(bubble);

    if (sender === 'bot' && matched_intent) {
      const meta = document.createElement('div');
      meta.className = 'meta-row';

      const badge = document.createElement('span');
      badge.className = 'nlu-badge';
      const pct = confidence !== null ? Math.round(Number(confidence) * 100) : 0;
      badge.textContent = `intent: ${matched_intent} (${pct}%)`;

      meta.appendChild(badge);
      row.appendChild(meta);
    }

    chatMessages.appendChild(row);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  function showTypingIndicator() {
    const row = document.createElement('div');
    row.className = 'message-row bot';
    row.id = 'typingRow';

    const bubble = document.createElement('div');
    bubble.className = 'bubble';

    const dots = document.createElement('div');
    dots.className = 'typing-dots';
    dots.innerHTML = '<span></span><span></span><span></span>';

    bubble.appendChild(dots);
    row.appendChild(bubble);
    chatMessages.appendChild(row);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  function removeTypingIndicator() {
    const typingRow = document.getElementById('typingRow');
    if (typingRow) {
      typingRow.remove();
    }
  }

  function renderQuickReplies(replies) {
    quickRepliesBar.innerHTML = '';
    if (!Array.isArray(replies) || replies.length === 0) {
      return;
    }

    replies.forEach((label) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'quick-chip';
      btn.textContent = label;
      btn.addEventListener('click', () => {
        sendMessage(label);
      });
      quickRepliesBar.appendChild(btn);
    });
  }

  async function apiRequest(url, options = {}) {
    const res = await fetch(url, {
      headers: { 'Content-Type': 'application/json' },
      ...options,
    });
    const json = await res.json();
    if (!res.ok || !json.ok) {
      throw new Error(json.error || 'Terjadi kesalahan pada server.');
    }
    updateDriverBadge(json.driver);
    return json;
  }

  async function loadHistory() {
    chatMessages.innerHTML = '';
    try {
      const res = await apiRequest(`api/history.php?session_id=${encodeURIComponent(sessionId)}`);
      if (res.messages.length === 0) {
        appendMessage({
          sender: 'bot',
          message: 'Halo! Selamat datang di RasaChat Lite. Silakan ketik pesan atau pilih tombol cepat di bawah.',
          matched_intent: 'greet',
          confidence: 1,
        });
        renderQuickReplies(['Halo', 'Apa yang bisa kamu lakukan?', 'Apa itu IPPL?', 'Jam berapa sekarang?']);
        return;
      }

      res.messages.forEach(appendMessage);
      renderQuickReplies(['Bantuan', 'Siapa kamu?', 'Jam berapa sekarang?']);
    } catch (err) {
      appendMessage({ sender: 'bot', message: 'Gagal memuat riwayat: ' + err.message });
    }
  }

  async function sendMessage(text) {
    const trimmed = text.trim();
    if (!trimmed) {
      return;
    }

    appendMessage({ sender: 'user', message: trimmed });
    messageInput.value = '';
    renderQuickReplies([]);
    sendBtn.disabled = true;
    showTypingIndicator();

    try {
      const res = await apiRequest('api/chat.php', {
        method: 'POST',
        body: JSON.stringify({ session_id: sessionId, message: trimmed }),
      });

      removeTypingIndicator();
      appendMessage({
        sender: 'bot',
        message: res.data.reply,
        matched_intent: res.data.intent,
        confidence: res.data.confidence,
      });
      renderQuickReplies(res.data.quick_replies || []);
    } catch (err) {
      removeTypingIndicator();
      appendMessage({
        sender: 'bot',
        message: 'Terjadi kesalahan: ' + err.message,
      });
    } finally {
      sendBtn.disabled = false;
      messageInput.focus();
    }
  }

  async function loadIntents() {
    try {
      const res = await apiRequest('api/intents.php');
      intentCount.textContent = String(res.intents.length);
      intentList.innerHTML = '';

      res.intents.forEach((item) => {
        const li = document.createElement('li');
        li.className = 'intent-item';

        const body = document.createElement('div');
        body.className = 'intent-item-body';

        const tag = document.createElement('span');
        tag.className = 'intent-tag';
        tag.textContent = item.intent_name;

        const patterns = document.createElement('p');
        patterns.className = 'intent-patterns';
        patterns.textContent = item.patterns;
        patterns.title = item.patterns;

        body.appendChild(tag);
        body.appendChild(patterns);

        const actions = document.createElement('div');
        actions.className = 'intent-actions';

        const firstSample = (item.patterns || '').split('|')[0].trim();
        const tryBtn = document.createElement('button');
        tryBtn.type = 'button';
        tryBtn.className = 'btn-icon';
        tryBtn.textContent = 'Uji';
        tryBtn.title = `Kirim contoh "${firstSample}"`;
        tryBtn.addEventListener('click', () => {
          if (firstSample) {
            sidebar.classList.remove('open');
            sendMessage(firstSample);
          }
        });

        const delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'btn-icon delete';
        delBtn.textContent = '×';
        delBtn.title = `Hapus intent ${item.intent_name}`;
        delBtn.addEventListener('click', () => deleteIntent(item.id, item.intent_name));

        actions.appendChild(tryBtn);
        actions.appendChild(delBtn);

        li.appendChild(body);
        li.appendChild(actions);
        intentList.appendChild(li);
      });
    } catch (err) {
      intentFeedback.className = 'form-feedback err';
      intentFeedback.textContent = err.message;
    }
  }

  async function deleteIntent(id, name) {
    if (!confirm(`Hapus intent "${name}"?`)) {
      return;
    }
    try {
      await apiRequest(`api/intents.php?id=${encodeURIComponent(id)}`, { method: 'DELETE' });
      await loadIntents();
    } catch (err) {
      alert('Gagal menghapus intent: ' + err.message);
    }
  }

  chatForm.addEventListener('submit', (e) => {
    e.preventDefault();
    sendMessage(messageInput.value);
  });

  resetChatBtn.addEventListener('click', async () => {
    try {
      await apiRequest(`api/history.php?session_id=${encodeURIComponent(sessionId)}`, {
        method: 'DELETE',
      });
      await loadHistory();
    } catch (err) {
      alert('Gagal mereset riwayat: ' + err.message);
    }
  });

  intentForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    intentFeedback.className = 'form-feedback';
    intentFeedback.textContent = 'Menyimpan...';

    try {
      await apiRequest('api/intents.php', {
        method: 'POST',
        body: JSON.stringify({
          intent_name: intentNameInput.value,
          patterns: intentPatternsInput.value,
          response: intentResponseInput.value,
          quick_replies: intentQuickRepliesInput.value,
        }),
      });
      intentFeedback.className = 'form-feedback ok';
      intentFeedback.textContent = 'Intent tersimpan ke database SQL.';
      intentForm.reset();
      await loadIntents();
    } catch (err) {
      intentFeedback.className = 'form-feedback err';
      intentFeedback.textContent = err.message;
    }
  });

  refreshIntentsBtn.addEventListener('click', loadIntents);

  toggleSidebarBtn.addEventListener('click', () => {
    sidebar.classList.toggle('open');
  });

  document.addEventListener('click', (e) => {
    if (
      window.innerWidth <= 860 &&
      sidebar.classList.contains('open') &&
      !sidebar.contains(e.target) &&
      e.target !== toggleSidebarBtn
    ) {
      sidebar.classList.remove('open');
    }
  });

  loadHistory();
  loadIntents();
})();
