<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bidders</title>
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

  /* Page Header */
  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
  }

  .page-title {
    font-size: 24px;
    font-weight: 700;
  }

  .page-sub {
    color: var(--text2);
    font-size: 14px;
    margin-top: 4px;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 13px;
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

  .btn-danger {
    background: var(--redbg);
    color: var(--red);
    border: 1px solid var(--red);
  }

  .btn-danger:hover {
    background: var(--red);
    color: #fff;
  }

  .btn-sm {
    padding: 4px 10px;
    font-size: 12px;
  }

  /* Bidder Card */
  .bidder-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
    margin-bottom: 14px;
  }

  .bidder-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
  }

  .bidder-info {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
  }

  .bidder-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: 700;
    flex-shrink: 0;
    background: #4a3b2e;
    color: #fff;
  }

  .bidder-name {
    font-size: 17px;
    font-weight: 700;
  }

  .bidder-email {
    color: var(--text2);
    font-size: 13px;
    margin-top: 2px;
  }

  .badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
  }

  .badge-blue {
    background: var(--bluebg);
    color: var(--blue);
  }

  .badge-green {
    background: var(--accentbg);
    color: var(--accent);
  }

  .bidder-stats {
    display: flex;
    gap: 40px;
    margin-top: 16px;
    flex-wrap: wrap;
  }

  .stat-item {
    display: flex;
    flex-direction: column;
  }

  .stat-label {
    color: var(--text3);
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .stat-value {
    font-size: 16px;
    font-weight: 700;
    margin-top: 2px;
  }

  .stat-value.green {
    color: var(--accent);
  }

  .stat-value.white {
    color: var(--text);
  }

  .bidder-notes {
    margin-top: 14px;
    background: var(--surface2);
    padding: 10px 14px;
    border-radius: 6px;
    font-size: 13px;
    color: var(--text2);
  }

  .bidder-actions {
    display: flex;
    gap: 8px;
  }

  /* ===== Profile History Table inside Bidder Card ===== */
  .profile-history-wrap {
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px solid var(--border);
  }

  .history-label {
    font-size: 11px;
    font-weight: 700;
    color: var(--text2);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
  }

  .history-table-inline {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
  }

  .history-table-inline th {
    text-align: left;
    color: var(--text3);
    font-size: 10px;
    text-transform: uppercase;
    padding: 6px 8px;
    border-bottom: 1px solid var(--border);
  }

  .history-table-inline td {
    padding: 6px 8px;
    border-bottom: 1px solid var(--border);
    color: var(--text);
  }

  .history-table-inline tr:last-child td {
    border-bottom: none;
  }

  /* ========== MODALS ========== */
  .modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.75);
    z-index: 999;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .modal-overlay.open {
    display: flex;
  }

  .modal-box {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    width: 100%;
    max-width: 520px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 24px;
    box-shadow: var(--shadow);
  }

  .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }

  .modal-title {
    font-size: 20px;
    font-weight: 700;
  }

  .modal-close {
    background: none;
    border: none;
    color: var(--text3);
    font-size: 24px;
    cursor: pointer;
    line-height: 1;
    padding: 0 4px;
  }

  .modal-close:hover {
    color: var(--text);
  }

  /* Form */
  .form-group {
    margin-bottom: 16px;
  }

  .form-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    color: var(--text2);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
  }

  .form-control {
    width: 100%;
    padding: 10px 12px;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 8px;
    color: var(--text);
    font-size: 13px;
    font-family: inherit;
    transition: border-color 0.15s;
  }

  .form-control:focus {
    outline: none;
    border-color: var(--accent);
  }

  textarea.form-control {
    resize: vertical;
    min-height: 70px;
  }

  .form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
  }

  /* Modal Actions */
  .modal-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 20px;
  }

  @media (max-width: 900px) {
    .bidder-header {
      flex-direction: column;
      gap: 12px;
    }

    .bidder-actions {
      align-self: flex-start;
    }

    .form-row-2 {
      grid-template-columns: 1fr;
    }
  }
</style>

<body>
  <div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main">
      <?php include 'includes/navbar.php'; ?>
      <div class="content">
        <div class="page active" id="page-bidders">

          <div class="page-header">
            <div>
              <div class="page-title">Bidders</div>
              <div class="page-sub">Your bidding team and assignments</div>
            </div>
            <button class="btn btn-primary" onclick="openAddBidder()">+ Add Bidder</button>
          </div>

          <!-- Bidders List -->
          <div id="bidders-list">
            <!-- Bidders will be rendered by JavaScript -->
          </div>

        </div>
      </div>
      <?php include 'includes/footer.php'; ?>
    </div>
  </div>

  <!-- ============================================================ -->
  <!-- MODAL: Add / Edit Bidder                                     -->
  <!-- ============================================================ -->
  <div class="modal-overlay" id="modal-add-bidder">
    <div class="modal-box">
      <div class="modal-header">
        <div class="modal-title" id="bidder-modal-title">Add Bidder</div>
        <button class="modal-close" onclick="closeModal('modal-add-bidder')">×</button>
      </div>
      <input type="hidden" id="edit-bidder-id">

      <div class="form-group">
        <label class="form-label">Full Name *</label>
        <input type="text" class="form-control" id="f-name" placeholder="e.g. Aisha Khan">
      </div>
      <div class="form-group">
        <label class="form-label">Contact / WhatsApp</label>
        <input type="text" class="form-control" id="f-contact" placeholder="Phone or email">
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Monthly Salary (USD)</label>
          <input type="number" class="form-control" id="f-salary" placeholder="e.g. 300" min="0">
        </div>
        <div class="form-group">
          <label class="form-label">Pay Day (day of month)</label>
          <!-- ✅ UPDATED: Dropdown (1 to 10) -->
          <select class="form-control" id="f-payday">
            <option value="">Select Day</option>
            <option value="1">1st</option>
            <option value="2">2nd</option>
            <option value="3">3rd</option>
            <option value="4">4th</option>
            <option value="5">5th</option>
            <option value="6">6th</option>
            <option value="7">7th</option>
            <option value="8">8th</option>
            <option value="9">9th</option>
            <option value="10">10th</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Skill / Specialization</label>
        <input type="text" class="form-control" id="f-skill" placeholder="e.g. Web Dev, Writing...">
      </div>
      <div class="form-group">
        <label class="form-label">Notes</label>
        <textarea class="form-control" id="f-notes" placeholder="Notes about this bidder..."></textarea>
      </div>

      <div class="modal-actions">
        <button class="btn btn-ghost" onclick="closeModal('modal-add-bidder')">Cancel</button>
        <button class="btn btn-primary" onclick="saveBidder()">Save Bidder</button>
      </div>
    </div>
  </div>

</body>

<script>
  /* ============================================================
   * LOCAL STORAGE LOAD & SAVE (BIDDERS & PROFILES)
   * ============================================================ */
  function loadBidders() {
    const stored = localStorage.getItem('upwork_bidders');
    if (stored) {
      return JSON.parse(stored);
    }
    return [{
      id: 'b1',
      name: 'Haris',
      contact: 'Haris@yopmail.com',
      salary: 50000,
      payDay: 10,
      skill: 'Bidder',
      notes: 'Test',
      createdAt: 'Jul 29, 2026',
      updatedAt: 'Jul 29, 2026'
    }];
  }

  function loadProfiles() {
    const stored = localStorage.getItem('upwork_profiles');
    if (stored) {
      return JSON.parse(stored);
    }
    return []; // Fallback if no profiles in storage
  }
  let bidders = loadBidders();
  let profiles = loadProfiles();

  function saveBiddersToStorage() {
    localStorage.setItem('upwork_bidders', JSON.stringify(bidders));
  }
  /* ============================================================
   * DOM HELPERS & RENDER
   * ============================================================ */
  function closeModal(id) {
    document.getElementById(id).classList.remove('open');
  }
  document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', function(e) {
      if (e.target === this) this.classList.remove('open');
    });
  });

  function getOrdinal(n) {
    if (n >= 11 && n <= 13) return n + 'th';
    switch (n % 10) {
      case 1:
        return n + 'st';
      case 2:
        return n + 'nd';
      case 3:
        return n + 'rd';
      default:
        return n + 'th';
    }
  }

  function renderBidders() {
    const container = document.getElementById('bidders-list');
    if (bidders.length === 0) {
      container.innerHTML =
        `<div style="color:var(--text3); text-align:center; padding:30px;">No bidders added yet.</div>`;
      return;
    }
    container.innerHTML = bidders.map(b => {
      // Find profiles assigned to this bidder (matching by bidderId)
      const assignedProfiles = profiles.filter(p => p.bidderId === b.id);
      return `
      <div class="bidder-card">
        <div class="bidder-header">
          <div class="bidder-info">
            <div class="bidder-avatar">${b.name.charAt(0).toUpperCase()}</div>
            <div>
              <div class="bidder-name">${b.name}</div>
              <div class="bidder-email">${b.contact || '—'}</div>
            </div>
            <div style="display:flex;gap:6px;margin-left:6px;align-items:center;flex-wrap:wrap;">
              <span class="badge badge-blue">${b.skill || 'Bidder'}</span>
              <span class="badge badge-green">✓ Paid this month</span>
            </div>
          </div>
          <div class="bidder-actions">
            <button class="btn btn-ghost btn-sm" onclick="editBidder('${b.id}')">✏️ Edit</button>
            <button class="btn btn-danger btn-sm" onclick="deleteBidder('${b.id}')">🗑️</button>
          </div>
        </div>

        <div class="bidder-stats">
          <div class="stat-item">
            <span class="stat-label">Salary</span>
            <span class="stat-value green">${b.salary.toLocaleString()}/mo</span>
          </div>
          <div class="stat-item">
            <span class="stat-label">Pay Day</span>
            <span class="stat-value white">${b.payDay ? getOrdinal(b.payDay) : '—'}</span>
          </div>
          <div class="stat-item">
            <span class="stat-label">Profiles</span>
            <span class="stat-value white">${assignedProfiles.length}</span>
          </div>
        </div>

        ${b.notes ? `<div class="bidder-notes">${b.notes}</div>` : ''}

        <!-- ✅ Profile History Table (Inside Card) -->
        <div class="profile-history-wrap">
          <div class="history-label">Assigned Profiles History</div>
          ${assignedProfiles.length > 0 ? `
          <table class="history-table-inline">
            <thead>
              <tr>
                <th>#</th>
                <th>Niche</th>
                <th>Profile Name</th>
                <th>Start Date</th>
              </tr>
            </thead>
            <tbody>
              ${assignedProfiles.map((p, idx) => `
                <tr>
                  <td>${idx + 1}</td>
                  <td>${p.niche}</td>
                  <td>${p.name}</td>
                  <td>${p.startDate || p.createdAt || '—'}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
          ` : `
          <div style="color:var(--text3); font-size:12px; padding:6px 0;">No profiles assigned yet.</div>
          `}
        </div>
      </div>
      `;
    }).join('');
  }
  /* ============================================================
   * CRUD OPERATIONS
   * ============================================================ */
  function openAddBidder() {
    document.getElementById('edit-bidder-id').value = '';
    document.getElementById('bidder-modal-title').textContent = 'Add Bidder';
    document.getElementById('f-name').value = '';
    document.getElementById('f-contact').value = '';
    document.getElementById('f-salary').value = '';
    document.getElementById('f-payday').value = '';
    document.getElementById('f-skill').value = '';
    document.getElementById('f-notes').value = '';
    document.getElementById('modal-add-bidder').classList.add('open');
  }

  function editBidder(id) {
    const bidder = bidders.find(b => b.id === id);
    if (!bidder) return;
    document.getElementById('edit-bidder-id').value = bidder.id;
    document.getElementById('bidder-modal-title').textContent = 'Edit Bidder';
    document.getElementById('f-name').value = bidder.name;
    document.getElementById('f-contact').value = bidder.contact || '';
    document.getElementById('f-salary').value = bidder.salary;
    document.getElementById('f-payday').value = bidder.payDay || '';
    document.getElementById('f-skill').value = bidder.skill || '';
    document.getElementById('f-notes').value = bidder.notes || '';
    document.getElementById('modal-add-bidder').classList.add('open');
  }

  function saveBidder() {
    const name = document.getElementById('f-name').value.trim();
    if (!name) {
      alert('Please enter a Full Name.');
      return;
    }
    const editId = document.getElementById('edit-bidder-id').value;
    const isEdit = editId !== '';
    const dateNow = new Date().toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric'
    });
    const data = {
      name: name,
      contact: document.getElementById('f-contact').value.trim(),
      salary: parseFloat(document.getElementById('f-salary').value) || 0,
      payDay: parseInt(document.getElementById('f-payday').value) || 0,
      skill: document.getElementById('f-skill').value.trim(),
      notes: document.getElementById('f-notes').value.trim(),
      updatedAt: dateNow
    };
    if (isEdit) {
      const idx = bidders.findIndex(b => b.id === editId);
      if (idx > -1) {
        bidders[idx] = {
          ...bidders[idx],
          ...data
        };
      }
    } else {
      data.id = 'b' + Date.now();
      data.createdAt = dateNow;
      bidders.push(data);
    }
    saveBiddersToStorage();
    closeModal('modal-add-bidder');
    renderBidders();
  }

  function deleteBidder(id) {
    if (!confirm('Delete this bidder?')) return;
    bidders = bidders.filter(b => b.id !== id);
    saveBiddersToStorage();
    renderBidders();
  }
  /* ============================================================
   * INIT
   * ============================================================ */
  document.getElementById('page-title').textContent = 'Bidders';
  document.getElementById('page-bread').textContent = 'System / Bidders';
  renderBidders();
</script>

</html>