<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daily Planner</title>
</head>
<style>
  :root {
    --bg: #0f1117;
    --surface: #1a1d27;
    --surface2: #22263a;
    --border: #2e3250;
    --accent: #14a800;
    --accentbg: rgba(20, 168, 0, 0.1);
    --yellow: #f4c542;
    --yellowbg: rgba(244, 197, 66, 0.1);
    --red: #e05555;
    --redbg: rgba(224, 85, 85, 0.1);
    --blue: #4a9eff;
    --bluebg: rgba(74, 158, 255, 0.1);
    --purple: #9b59f7;
    --purplebg: rgba(155, 89, 247, 0.1);
    --text: #e8eaf0;
    --text2: #8890b0;
    --text3: #5a6080;
    --shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    --radius: 10px;
    --sidebar-width: 210px;
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    font-family: 'Segoe UI', system-ui, sans-serif;
    background: var(--bg);
    color: var(--text);
  }

  .layout {
    display: flex;
    min-height: 100vh;
  }

  .main {
    margin-left: var(--sidebar-width);
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .content {
    padding: 24px 20px;
    flex: 1;
  }

  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px;
  }

  .card-title {
    font-size: 11px;
    font-weight: 700;
    color: var(--text2);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 12px;
  }

  .section-row {
    display: flex;
    gap: 14px;
    margin-bottom: 14px;
  }

  .section-row>* {
    flex: 1;
  }

  /* Form Inputs */
  input,
  textarea,
  select {
    width: 100%;
    padding: 8px 11px;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 7px;
    color: var(--text);
    font-size: 13px;
    font-family: inherit;
    transition: border-color 0.15s;
  }

  input:focus,
  textarea:focus,
  select:focus {
    outline: none;
    border-color: var(--accent);
  }

  textarea {
    resize: vertical;
    min-height: 80px;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.15s;
    white-space: nowrap;
  }

  .btn-primary {
    background: var(--accent);
    color: #fff;
  }

  .btn-primary:hover {
    background: #1dbb00;
  }

  .btn-ghost {
    background: var(--surface2);
    color: var(--text2);
    border: 1px solid var(--border);
  }

  .btn-ghost:hover {
    color: var(--text);
    border-color: #5a6080;
  }

  .btn-sm {
    padding: 4px 10px;
    font-size: 12px;
  }

  .avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
  }

  .av-green {
    background: var(--accentbg);
    color: var(--accent);
  }

  .av-blue {
    background: var(--bluebg);
    color: var(--blue);
  }

  .av-purple {
    background: var(--purplebg);
    color: var(--purple);
  }

  .av-yellow {
    background: var(--yellowbg);
    color: var(--yellow);
  }

  /* Todo List */
  .todo-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 9px 11px;
    border-radius: 8px;
    background: var(--surface2);
    margin-bottom: 5px;
    border: 1px solid var(--border);
  }

  .todo-item.done {
    opacity: 0.5;
  }

  .todo-item .todo-text {
    flex: 1;
    font-size: 13px;
    line-height: 1.4;
  }

  .priority-high {
    border-left: 3px solid var(--red);
  }

  .priority-med {
    border-left: 3px solid var(--yellow);
  }

  .priority-low {
    border-left: 3px solid var(--accent);
  }

  .quick-add {
    display: flex;
    gap: 7px;
    margin-bottom: 12px;
    align-items: center;
  }

  .quick-add textarea {
    flex: 1;
  }

  .quick-add select {
    flex-shrink: 0;
  }

  .badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 600;
    background: var(--surface);
    color: var(--text2);
    border: 1px solid var(--border);
  }

  @media (max-width: 900px) {
    .section-row {
      flex-direction: column;
    }
  }
</style>

<body>
  <div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main">
      <?php include 'includes/navbar.php'; ?>
      <div class="content">
        <div class="page active" id="page-planner">

          <div
            style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:10px;">
            <div>
              <div style="font-size:24px;font-weight:700;">Daily Planner</div>
              <div id="planner-date-label" style="color:var(--text2);font-size:14px;margin-top:2px;"></div>
            </div>
            <div style="display:flex;gap:7px;align-items:center;">
              <button class="btn btn-ghost" onclick="changeDate(-1)">← Prev</button>
              <button class="btn btn-ghost" onclick="changeDate(0)">Today</button>
              <button class="btn btn-ghost" onclick="changeDate(1)">Next →</button>
            </div>
          </div>

          <div class="section-row">
            <div style="flex:1.2">
              <!-- Notes -->
              <div class="card">
                <div class="card-title">📝 Notes</div>
                <textarea id="daily-notes" placeholder="Write your notes for today..." style="min-height:130px;"
                  oninput="saveNotes()"></textarea>
              </div>

              <!-- Todos -->
              <div class="card mt-14" style="margin-top:14px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                  <div class="card-title" style="margin-bottom:0;">✅ Todos</div>
                  <span style="font-size:11px;color:var(--text3);" id="todo-counter"></span>
                </div>

                <div class="quick-add">
                  <select id="todo-priority" style="width:90px;padding:6px;">
                    <option value="high">🔴 High</option>
                    <option value="med" selected>🟡 Med</option>
                    <option value="low">🟢 Low</option>
                  </select>

                  <!-- Assign to Bidder Dropdown -->
                  <select id="todo-bidder" style="width:110px;padding:6px;">
                    <option value="">-- Assign --</option>
                  </select>

                  <textarea id="todo-input" placeholder="Add a task and press Enter..." style="min-height:50px;"
                    onkeydown="if(event.key==='Enter'){event.preventDefault(); addTodo();}"></textarea>

                  <button class="btn btn-primary btn-sm" onclick="addTodo()" style="flex-shrink:0;">Add</button>
                </div>

                <div id="todos-list">
                  <!-- Generated Dynamically -->
                </div>
              </div>
            </div>

            <!-- Right Sidebar -->
            <div style="flex:1">
              <div class="card">
                <div class="card-title">📋 Active Profile Quick-Log</div>
                <div id="profile-quicklog">
                  <!-- Generated Dynamically -->
                </div>
              </div>

              <div class="card mt-14" style="margin-top:14px;">
                <div class="card-title">🧑‍💼 Bidder Contacts</div>
                <div id="bidder-contacts">
                  <!-- Generated Dynamically -->
                </div>
              </div>

              <div class="card mt-14" style="margin-top:14px;">
                <div class="card-title">💱 USD → PKR Converter</div>
                <div style="display:flex;flex-direction:column;gap:10px;">
                  <input id="usd-amount" type="number" min="0" step="0.01" placeholder="Amount in USD" />
                  <button class="btn btn-primary btn-sm" onclick="convertUsdToPkr()"
                    style="width:100%;">Convert</button>
                  <div id="pkr-result" style="color:var(--text2);font-size:13px;">Enter a USD amount and click Convert.
                  </div>
                  <div style="color:var(--text3);font-size:11px;">Rate: 1 USD = 280 PKR</div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
      <?php include 'includes/footer.php'; ?>
    </div>
  </div>
</body>
<script>
  /* ============================================================
   * MOCK DATA (Matches bidder.php, payment.php, profile.php)
   * ============================================================ */
  const bidders = [{
      id: 'b1',
      name: 'Haris',
      contact: 'Haris@yopmail.com'
    },
    {
      id: 'b2',
      name: 'Aisha Khan',
      contact: '+123456789'
    },
    {
      id: 'b3',
      name: 'Rahul Sharma',
      contact: '+987654321'
    },
    {
      id: 'b4',
      name: 'Maria Jones',
      contact: '+1122334455'
    }
  ];
  let profiles = [{
      id: 'p1',
      name: 'Daniyal',
      bidderId: 'b1',
      proposals: 9995
    },
    {
      id: 'p2',
      name: 'John Dev Profile',
      bidderId: 'b2',
      proposals: 14
    },
    {
      id: 'p3',
      name: 'Sarah Copywriting',
      bidderId: 'b2',
      proposals: 8
    },
    {
      id: 'p4',
      name: 'Design Pro',
      bidderId: 'b4',
      proposals: 5
    }
  ];
  /* ============================================================
   * STATE (Notes & Todos stored per date)
   * ============================================================ */
  const state = {
    notes: {}, // { '2026-07-29': 'text content', ... }
    todos: {}, // { '2026-07-29': [ {id, text, priority, bidder, done}, ... ] }
    currentDate: getTodayStr() // YYYY-MM-DD
  };

  function getTodayStr() {
    return new Date().toISOString().slice(0, 10);
  }

  function formatDateDisplay(dateStr) {
    const d = new Date(dateStr + 'T12:00:00');
    return d.toLocaleDateString('en-US', {
      weekday: 'long',
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });
  }

  function getBidderName(id) {
    const b = bidders.find(x => x.id === id);
    return b ? b.name : 'Unassigned';
  }

  function getBidderAvatar(name) {
    return name.charAt(0).toUpperCase();
  }
  const USD_TO_PKR_RATE = 280;

  function formatPkr(amount) {
    return 'PKR ' + Number(amount).toLocaleString('en-PK');
  }

  function convertUsdToPkr() {
    const usd = parseFloat(document.getElementById('usd-amount').value);
    const result = document.getElementById('pkr-result');
    if (!usd || usd <= 0) {
      result.textContent = 'Enter a valid USD amount.';
      return;
    }
    const pkr = usd * USD_TO_PKR_RATE;
    result.textContent = `${formatPkr(pkr)} (${usd.toFixed(2)} USD × ${USD_TO_PKR_RATE})`;
  }
  /* ============================================================
   * DATE NAVIGATION & UI UPDATE
   * ============================================================ */
  function changeDate(delta) {
    if (delta === 0) {
      state.currentDate = getTodayStr();
    } else {
      const d = new Date(state.currentDate + 'T12:00:00');
      d.setDate(d.getDate() + delta);
      state.currentDate = d.toISOString().slice(0, 10);
    }
    renderPlanner();
  }

  function renderPlanner() {
    // Update Header
    document.getElementById('planner-date-label').textContent = formatDateDisplay(state.currentDate);
    // Load Notes
    document.getElementById('daily-notes').value = state.notes[state.currentDate] || '';
    // Render Todos
    renderTodos();
    // Render Right Sidebar
    renderProfileQuickLog();
    renderBidderContacts();
    // Populate Todo Bidder dropdown
    const sel = document.getElementById('todo-bidder');
    const curVal = sel.value;
    sel.innerHTML = '<option value="">-- Assign --</option>';
    bidders.forEach(b => {
      sel.innerHTML += `<option value="${b.id}">${b.name}</option>`;
    });
    sel.value = curVal;
  }
  /* ============================================================
   * NOTES (History per date)
   * ============================================================ */
  function saveNotes() {
    const val = document.getElementById('daily-notes').value;
    if (val.trim() === '') {
      delete state.notes[state.currentDate];
    } else {
      state.notes[state.currentDate] = val;
    }
  }
  /* ============================================================
   * TODOS (Add, Toggle, Delete)
   * ============================================================ */
  function addTodo() {
    const input = document.getElementById('todo-input');
    const text = input.value.trim();
    if (!text) return;
    const priority = document.getElementById('todo-priority').value;
    const bidderId = document.getElementById('todo-bidder').value;
    if (!state.todos[state.currentDate]) {
      state.todos[state.currentDate] = [];
    }
    state.todos[state.currentDate].push({
      id: 't' + Date.now(),
      text: text,
      priority: priority,
      bidder: bidderId,
      done: false
    });
    input.value = '';
    renderTodos();
  }

  function toggleTodo(id) {
    const todos = state.todos[state.currentDate] || [];
    const todo = todos.find(t => t.id === id);
    if (todo) {
      todo.done = !todo.done;
      renderTodos();
    }
  }

  function deleteTodo(id) {
    if (!confirm('Delete this task?')) return;
    const todos = state.todos[state.currentDate] || [];
    state.todos[state.currentDate] = todos.filter(t => t.id !== id);
    renderTodos();
  }

  function renderTodos() {
    const list = document.getElementById('todos-list');
    const counter = document.getElementById('todo-counter');
    const todos = state.todos[state.currentDate] || [];
    const done = todos.filter(t => t.done).length;
    counter.textContent = `${done}/${todos.length} done`;
    if (todos.length === 0) {
      list.innerHTML = '<div style="color:var(--text3);font-size:13px;padding:8px 0;">No tasks for today.</div>';
      return;
    }
    list.innerHTML = todos.map(t => {
      const bidderName = t.bidder ?
        `<span class="badge" style="margin-left:6px;">${getBidderName(t.bidder)}</span>` : '';
      return `
        <div class="todo-item priority-${t.priority} ${t.done ? 'done' : ''}">
          <div style="display:flex;align-items:center;gap:8px;flex:1;">
            <input type="checkbox" ${t.done ? 'checked' : ''} onclick="toggleTodo('${t.id}')" style="width:16px;height:16px;flex-shrink:0;accent-color:var(--accent);">
            <div class="todo-text">${t.text} ${bidderName}</div>
          </div>
          <button onclick="deleteTodo('${t.id}')" style="background:none;border:none;color:var(--text3);cursor:pointer;font-size:18px;padding:0 2px;line-height:1;">×</button>
        </div>
      `;
    }).join('');
  }
  /* ============================================================
   * RIGHT SIDEBAR - Active Profiles & Bidders
   * ============================================================ */
  function renderProfileQuickLog() {
    const container = document.getElementById('profile-quicklog');
    if (profiles.length === 0) {
      container.innerHTML = '<div style="color:var(--text3);font-size:13px;">No active profiles.</div>';
      return;
    }
    container.innerHTML = profiles.map(p => `
      <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--border);">
        <div>
          <div style="font-size:13px;font-weight:600;">${p.name}</div>
          <div style="color:var(--text3);font-size:11px;">${getBidderName(p.bidderId)} · ${p.proposals} bids</div>
        </div>
        <button class="btn btn-primary btn-sm" onclick="addBid('${p.id}')">+1 Bid</button>
      </div>
    `).join('');
  }

  function addBid(id) {
    const p = profiles.find(x => x.id === id);
    if (p) {
      p.proposals = (p.proposals || 0) + 1;
      renderProfileQuickLog();
    }
  }

  function renderBidderContacts() {
    const container = document.getElementById('bidder-contacts');
    if (bidders.length === 0) {
      container.innerHTML = '<div style="color:var(--text3);font-size:13px;">No bidders available.</div>';
      return;
    }
    container.innerHTML = bidders.map(b => {
      const assigned = profiles.filter(p => p.bidderId === b.id);
      const totalBids = assigned.reduce((sum, p) => sum + (p.proposals || 0), 0);
      const isWhatsApp = b.contact && b.contact.includes('+');
      return `
        <div style="display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid var(--border);">
          <div class="avatar av-green" style="width:32px;height:32px;font-size:12px;">${getBidderAvatar(b.name)}</div>
          <div style="flex:1;">
            <div style="font-size:13px;font-weight:600;">${b.name}</div>
            <div style="color:var(--text3);font-size:11px;">${assigned.length} profile(s) · ${totalBids} total bids</div>
          </div>
          ${isWhatsApp ? `<a href="https://wa.me/${b.contact.replace(/\D/g,'')}" target="_blank" class="btn btn-ghost btn-sm" title="WhatsApp">💬</a>` : ''}
        </div>
      `;
    }).join('');
  }
  /* ============================================================
   * INIT
   * ============================================================ */
  document.getElementById('page-title').textContent = 'Daily Planner';
  document.getElementById('page-bread').textContent = 'System / Daily Planner';
  renderPlanner();
</script>

</html>