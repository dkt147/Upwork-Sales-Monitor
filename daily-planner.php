<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daily Planner</title>
</head>
<style>
  :root {
    --bg: #f8fafc;
    --surface: #ffffff;
    --surface2: #f1f5f9;
    --border: #e5e7eb;
    --accent: #10b981;
    --accentbg: rgba(16, 185, 129, 0.1);
    --yellow: #f59e0b;
    --yellowbg: rgba(245, 158, 11, 0.1);
    --red: #ef4444;
    --redbg: rgba(239, 68, 68, 0.1);
    --blue: #3b82f6;
    --bluebg: rgba(59, 130, 246, 0.1);
    --purple: #8b5cf6;
    --purplebg: rgba(139, 92, 246, 0.1);
    --text: #1f2937;
    --text2: #6b7280;
    --text3: #9ca3af;
    --shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    --radius: 12px;
    --sidebar-width: 220px;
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
    padding: 24px 32px;
    flex: 1;
  }

  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px;
    box-shadow: var(--shadow);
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
    background: #fff;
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
    background: #059669;
  }

  .btn-ghost {
    background: var(--surface2);
    color: var(--text2);
    border: 1px solid var(--border);
  }

  .btn-ghost:hover {
    color: var(--text);
    background: #e5e7eb;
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

  .mt-14 {
    margin-top: 14px;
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
              <div class="card">
                <div class="card-title">📝 Notes</div>
                <textarea id="daily-notes" placeholder="Write your notes for today..."
                  style="min-height:130px;"></textarea>
              </div>
              <div class="card mt-14">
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
                  <select id="todo-bidder" style="width:110px;padding:6px;">
                    <option value="">-- Assign --</option>
                  </select>
                  <textarea id="todo-input" placeholder="Add a task and press Enter..." style="min-height:50px;"
                    onkeydown="if(event.key==='Enter'){event.preventDefault(); addTodo();}"></textarea>
                  <button class="btn btn-primary btn-sm" onclick="addTodo()" style="flex-shrink:0;">Add</button>
                </div>
                <div id="todos-list"></div>
              </div>
            </div>
            <div style="flex:1">
              <div class="card">
                <div class="card-title">📋 Active Profile Quick-Log</div>
                <div id="profile-quicklog"></div>
              </div>
              <div class="card mt-14">
                <div class="card-title">🧑‍💼 Bidder Contacts</div>
                <div id="bidder-contacts"></div>
              </div>
              <div class="card mt-14">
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
  function loadBidders() {
    const stored = localStorage.getItem('upwork_bidders');
    return stored ? JSON.parse(stored) : [{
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
  }

  function loadProfiles() {
    const stored = localStorage.getItem('upwork_profiles');
    return stored ? JSON.parse(stored) : [{
        id: 'p1',
        name: 'Daniyal',
        bidderId: 'b1',
        proposals: []
      },
      {
        id: 'p2',
        name: 'John Dev Profile',
        bidderId: 'b2',
        proposals: []
      },
      {
        id: 'p3',
        name: 'Sarah Copywriting',
        bidderId: 'b2',
        proposals: []
      },
      {
        id: 'p4',
        name: 'Design Pro',
        bidderId: 'b4',
        proposals: []
      }
    ];
  }
  let bidders = loadBidders();
  let profiles = loadProfiles();
  const NOTES_KEY = 'daily_notes';
  const TODOS_KEY = 'daily_todos';

  function loadDayData() {
    const notes = JSON.parse(localStorage.getItem(NOTES_KEY) || '{}');
    const todos = JSON.parse(localStorage.getItem(TODOS_KEY) || '{}');
    return {
      notes,
      todos
    };
  }

  function saveDayData(notes, todos) {
    localStorage.setItem(NOTES_KEY, JSON.stringify(notes));
    localStorage.setItem(TODOS_KEY, JSON.stringify(todos));
  }
  let {
    notes,
    todos
  } = loadDayData();
  let currentDate = getTodayStr();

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

  function changeDate(delta) {
    if (delta === 0) {
      currentDate = getTodayStr();
    } else {
      const d = new Date(currentDate + 'T12:00:00');
      d.setDate(d.getDate() + delta);
      currentDate = d.toISOString().slice(0, 10);
    }
    renderPlanner();
  }

  function renderPlanner() {
    document.getElementById('planner-date-label').textContent = formatDateDisplay(currentDate);
    const note = notes[currentDate] || '';
    document.getElementById('daily-notes').value = note;
    renderTodos();
    renderProfileQuickLog();
    renderBidderContacts();
    const sel = document.getElementById('todo-bidder');
    const curVal = sel.value;
    sel.innerHTML = '<option value="">-- Assign --</option>';
    bidders.forEach(b => {
      sel.innerHTML += `<option value="${b.id}">${b.name}</option>`;
    });
    sel.value = curVal;
  }

  function saveNotes() {
    const val = document.getElementById('daily-notes').value;
    if (val.trim() === '') {
      delete notes[currentDate];
    } else {
      notes[currentDate] = val;
    }
    localStorage.setItem(NOTES_KEY, JSON.stringify(notes));
  }
  document.getElementById('daily-notes').addEventListener('input', saveNotes);

  function addTodo() {
    const input = document.getElementById('todo-input');
    const text = input.value.trim();
    if (!text) return;
    const priority = document.getElementById('todo-priority').value;
    const bidderId = document.getElementById('todo-bidder').value;
    if (!todos[currentDate]) todos[currentDate] = [];
    todos[currentDate].push({
      id: 't' + Date.now(),
      text,
      priority,
      bidder: bidderId,
      done: false
    });
    localStorage.setItem(TODOS_KEY, JSON.stringify(todos));
    input.value = '';
    renderTodos();
  }

  function toggleTodo(id) {
    const list = todos[currentDate] || [];
    const todo = list.find(t => t.id === id);
    if (todo) {
      todo.done = !todo.done;
      localStorage.setItem(TODOS_KEY, JSON.stringify(todos));
      renderTodos();
    }
  }

  function deleteTodo(id) {
    if (!confirm('Delete this task?')) return;
    const list = todos[currentDate] || [];
    todos[currentDate] = list.filter(t => t.id !== id);
    localStorage.setItem(TODOS_KEY, JSON.stringify(todos));
    renderTodos();
  }

  function renderTodos() {
    const list = document.getElementById('todos-list');
    const counter = document.getElementById('todo-counter');
    const dayTodos = todos[currentDate] || [];
    const done = dayTodos.filter(t => t.done).length;
    counter.textContent = `${done}/${dayTodos.length} done`;
    if (dayTodos.length === 0) {
      list.innerHTML = '<div style="color:var(--text3);font-size:13px;padding:8px 0;">No tasks for today.</div>';
      return;
    }
    list.innerHTML = dayTodos.map(t => {
      const bidderName = t.bidder ?
        `<span class="badge" style="margin-left:6px;">${getBidderName(t.bidder)}</span>` : '';
      return `<div class="todo-item priority-${t.priority} ${t.done ? 'done' : ''}">
        <div style="display:flex;align-items:center;gap:8px;flex:1;">
          <input type="checkbox" ${t.done ? 'checked' : ''} onclick="toggleTodo('${t.id}')" style="width:16px;height:16px;flex-shrink:0;accent-color:var(--accent);">
          <div class="todo-text">${t.text} ${bidderName}</div>
        </div>
        <button onclick="deleteTodo('${t.id}')" style="background:none;border:none;color:var(--text3);cursor:pointer;font-size:18px;padding:0 2px;line-height:1;">×</button>
      </div>`;
    }).join('');
  }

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
          <div style="color:var(--text3);font-size:11px;">${getBidderName(p.bidderId)} · ${p.proposals ? p.proposals.length : 0} bids</div>
        </div>
        <button class="btn btn-primary btn-sm" onclick="addBid('${p.id}')">+1 Bid</button>
      </div>
    `).join('');
  }

  function addBid(id) {
    const profile = profiles.find(p => p.id === id);
    if (!profile) return;
    if (!profile.proposals) profile.proposals = [];
    profile.proposals.push({
      id: 'pr' + Date.now(),
      date: new Date().toISOString().slice(0, 10),
      status: 'submitted',
      paymentType: 'fixed',
      amount: 0,
      hours: 0,
      link: ''
    });
    localStorage.setItem('upwork_profiles', JSON.stringify(profiles));
    renderProfileQuickLog();
  }

  function renderBidderContacts() {
    const container = document.getElementById('bidder-contacts');
    if (bidders.length === 0) {
      container.innerHTML = '<div style="color:var(--text3);font-size:13px;">No bidders available.</div>';
      return;
    }
    container.innerHTML = bidders.map(b => {
      const assigned = profiles.filter(p => p.bidderId === b.id);
      const totalBids = assigned.reduce((sum, p) => sum + (p.proposals ? p.proposals.length : 0), 0);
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
  document.getElementById('page-title').textContent = 'Daily Planner';
  document.getElementById('page-bread').textContent = 'System / Daily Planner';
  renderPlanner();
</script>

</html>