<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profiles</title>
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
    --shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.06);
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

  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
  }

  .page-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--text);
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
    border-radius: 8px;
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

  .grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 14px;
  }

  .profile-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px 20px;
    box-shadow: var(--shadow);
  }

  .profile-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
  }

  .profile-name {
    font-size: 18px;
    font-weight: 700;
  }

  .profile-meta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px 16px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid var(--border);
  }

  .profile-meta-item {
    font-size: 12px;
    color: var(--text2);
  }

  .profile-meta-item strong {
    color: var(--text);
    display: block;
    font-size: 13px;
    margin-top: 2px;
  }

  .profile-actions {
    display: flex;
    gap: 6px;
    margin-top: 16px;
  }

  .profile-actions .btn {
    flex: 1;
    justify-content: center;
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

  .badge-green {
    background: var(--accentbg);
    color: var(--accent);
  }

  .badge-yellow {
    background: var(--yellowbg);
    color: var(--yellow);
  }

  .badge-blue {
    background: var(--bluebg);
    color: var(--blue);
  }

  .badge-red {
    background: var(--redbg);
    color: var(--red);
  }

  .badge-gray {
    background: var(--surface2);
    color: var(--text2);
  }

  .badge-purple {
    background: var(--purplebg);
    color: var(--purple);
  }

  .modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
    align-items: center;
    justify-content: center;
    padding: 20px;
    backdrop-filter: blur(4px);
  }

  .modal-overlay.open {
    display: flex;
  }

  .modal-box {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    width: 100%;
    max-width: 640px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 24px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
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
    background: #fff;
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

  .modal-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 20px;
  }

  .detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  .detail-item {
    margin-bottom: 12px;
  }

  .detail-label {
    font-size: 11px;
    color: var(--text3);
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .detail-value {
    font-size: 15px;
    font-weight: 600;
    margin-top: 4px;
  }

  .detail-value.green {
    color: var(--accent);
  }

  .detail-value.link {
    color: var(--blue);
    text-decoration: underline;
    cursor: pointer;
  }

  .detail-notes-box {
    background: var(--surface2);
    border-radius: 8px;
    padding: 14px;
    margin: 12px 0;
    border: 1px solid var(--border);
  }

  .detail-notes-box .notes-title {
    font-size: 11px;
    font-weight: 700;
    color: var(--text3);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
  }

  .detail-notes-box .notes-content {
    font-size: 14px;
    line-height: 1.5;
    color: var(--text);
  }

  .detail-footer {
    font-size: 11px;
    color: var(--text3);
    margin-top: 16px;
    display: flex;
    justify-content: space-between;
  }

  .history-wrapper {
    margin-top: 16px;
    border-top: 1px solid var(--border);
    padding-top: 14px;
  }

  .history-wrapper .card-title {
    margin-bottom: 8px;
  }

  .history-table-wrap {
    overflow-x: auto;
  }

  .history-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
  }

  .history-table th {
    padding: 8px 10px;
    text-align: left;
    color: var(--text2);
    font-size: 10px;
    text-transform: uppercase;
    border-bottom: 1px solid var(--border);
  }

  .history-table td {
    padding: 8px 10px;
    border-bottom: 1px solid var(--border);
    color: var(--text);
  }

  .history-table tr:last-child td {
    border-bottom: none;
  }

  @media (max-width: 1024px) {
    .grid-3 {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (max-width: 768px) {
    .grid-3 {
      grid-template-columns: 1fr;
    }

    .form-row-2,
    .detail-grid {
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
        <div class="page active" id="page-profiles">
          <div class="page-header">
            <div>
              <div class="page-title">Profiles</div>
              <div class="page-sub">Manage all your Upwork profiles</div>
            </div>
            <button class="btn btn-primary" onclick="openAddProfile()">+ Add Profile</button>
          </div>
          <div class="grid-3" id="profiles-grid"></div>
        </div>
      </div>
      <?php include 'includes/footer.php'; ?>
    </div>
  </div>
  <div class="modal-overlay" id="modal-add-profile">
    <div class="modal-box">
      <div class="modal-header">
        <div class="modal-title" id="add-modal-title">Add Profile</div><button class="modal-close"
          onclick="closeModal('modal-add-profile')">×</button>
      </div>
      <input type="hidden" id="edit-profile-id">
      <div class="form-group"><label class="form-label">Profile Name *</label><input type="text" class="form-control"
          id="f-name" placeholder="e.g. John Dev Profile"></div>
      <div class="form-group"><label class="form-label">Niche / Category *</label><input type="text"
          class="form-control" id="f-niche" placeholder="e.g. Web Development, Copywriting..."></div>
      <div class="form-group"><label class="form-label">Assigned Bidder</label><select class="form-control"
          id="f-bidder">
          <option value="">-- Unassigned --</option>
        </select></div>
      <div class="form-row-2">
        <div class="form-group"><label class="form-label">Start Date</label><input type="date" class="form-control"
            id="f-start-date"></div>
        <div class="form-group"><label class="form-label">Deal Close Amount (USD)</label><input type="number"
            class="form-control" id="f-deal-amount" placeholder="e.g. 5000" min="0"></div>
      </div>
      <div class="form-row-2">
        <div class="form-group"><label class="form-label">Payment Date</label><input type="date" class="form-control"
            id="f-payment-date"></div>
        <div class="form-group"><label class="form-label">Due Date</label><input type="date" class="form-control"
            id="f-due-date"></div>
      </div>
      <div class="form-group"><label class="form-label">Status</label><select class="form-control" id="f-status">
          <option value="active">Active</option>
          <option value="paused">Paused</option>
          <option value="optimizing">Optimizing</option>
          <option value="new">New</option>
        </select></div>
      <div class="form-group"><label class="form-label">Profile URL</label><input type="text" class="form-control"
          id="f-url" placeholder="https://..."></div>
      <div class="form-group"><label class="form-label">Notes</label><textarea class="form-control" id="f-notes"
          placeholder="Notes..."></textarea></div>
      <div class="modal-actions"><button class="btn btn-ghost"
          onclick="closeModal('modal-add-profile')">Cancel</button><button class="btn btn-primary"
          onclick="saveProfile()">Save Profile</button></div>
    </div>
  </div>
  <div class="modal-overlay" id="modal-profile-detail">
    <div class="modal-box" style="max-width: 640px;">
      <div class="modal-header">
        <div class="modal-title" id="detail-title">Profile Detail</div><button class="modal-close"
          onclick="closeModal('modal-profile-detail')">×</button>
      </div>
      <div id="detail-content">
        <div class="detail-grid">
          <div class="detail-item">
            <div class="detail-label">Niche</div>
            <div class="detail-value" id="d-niche">—</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Status</div>
            <div class="detail-value" id="d-status">—</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Start Date</div>
            <div class="detail-value green" id="d-start-date">—</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Deal Amount</div>
            <div class="detail-value green" id="d-deal-amount">—</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Payment Date</div>
            <div class="detail-value green" id="d-payment-date">—</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Due Date</div>
            <div class="detail-value green" id="d-due-date">—</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Assigned Bidder</div>
            <div class="detail-value" id="d-bidder">Unassigned</div>
          </div>
          <div class="detail-item">
            <div class="detail-label">Total Proposals</div>
            <div class="detail-value green" id="d-total-proposals">0</div>
          </div>
        </div>
        <div class="detail-item">
          <div class="detail-label">URL</div>
          <div class="detail-value link" id="d-url">—</div>
        </div>
        <div class="detail-notes-box">
          <div class="notes-title">Notes</div>
          <div class="notes-content" id="d-notes">—</div>
        </div>
        <div class="detail-footer"><span id="d-created">Created —</span><span id="d-updated">Updated —</span></div>
        <div class="history-wrapper">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
            <div class="card-title" style="margin-bottom:0;">📜 Proposal History</div>
            <button class="btn btn-primary btn-sm"
              onclick="closeModal('modal-profile-detail'); setTimeout(() => openHistoryModal(selectedProfileId), 100);">Manage
              History</button>
          </div>
          <div class="history-table-wrap">
            <table class="history-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Type</th>
                  <th>Amount / Hours</th>
                </tr>
              </thead>
              <tbody id="detail-history-list"></tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-actions"><button class="btn btn-danger btn-sm" onclick="deleteFromDetail()">🗑️ Delete</button>
      </div>
    </div>
  </div>
  <div class="modal-overlay" id="modal-proposal-history">
    <div class="modal-box" style="max-width: 620px;">
      <div class="modal-header">
        <div class="modal-title" id="history-modal-title">Proposal History</div><button class="modal-close"
          onclick="closeModal('modal-proposal-history')">×</button>
      </div>
      <input type="hidden" id="history-profile-id"><input type="hidden" id="edit-proposal-id">
      <div class="form-row-2">
        <div class="form-group"><label class="form-label">Proposal Date</label><input type="date" class="form-control"
            id="h-date"></div>
        <div class="form-group"><label class="form-label">Current Status</label><select class="form-control"
            id="h-status">
            <option value="submitted">Submitted</option>
            <option value="outbid">Outbid</option>
            <option value="cancelled">Cancelled</option>
            <option value="viewed">Viewed</option>
            <option value="interviewed">Interviewed</option>
            <option value="closed">Closed (Won)</option>
          </select></div>
      </div>
      <div class="form-group"><label class="form-label">Proposal Link</label><input type="text" class="form-control"
          id="h-link" placeholder="https://..."></div>
      <div class="form-row-2">
        <div class="form-group"><label class="form-label">Payment Type</label><select class="form-control"
            id="h-payment-type" onchange="togglePaymentFields()">
            <option value="fixed">Fixed Price</option>
            <option value="hourly">Per Hour</option>
          </select></div>
        <div class="form-group" id="amount-group"><label class="form-label">Amount (USD)</label><input type="number"
            class="form-control" id="h-amount" placeholder="e.g. 500" min="0"></div>
      </div>
      <div class="form-group" id="hours-group" style="display:none;"><label class="form-label">Total Hours
          Logged</label><input type="number" class="form-control" id="h-hours" placeholder="e.g. 40" min="0"></div>
      <div class="modal-actions" style="margin-bottom:16px;"><button class="btn btn-primary btn-sm"
          onclick="saveProposal()">💾 Save Proposal</button></div>
      <div style="border-top:1px solid var(--border); padding-top:14px;">
        <div class="card-title" style="margin-bottom:8px;">Existing Proposals</div>
        <div class="history-table-wrap">
          <table class="history-table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Status</th>
                <th>Type</th>
                <th>Amount / Hours</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="proposal-list-container"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</body>
<script>
  <?php require_once __DIR__ . '/includes/excel_data.php'; ?>
  const excelData = <?php echo json_encode(getDashboardExcelData(), JSON_UNESCAPED_UNICODE); ?>;
  function initProfiles() {
    if (!localStorage.getItem('upwork_profiles')) {
      const defaultProfiles = (excelData.profiles && excelData.profiles.length > 0 ? excelData.profiles : [{
        id: 'p1',
        name: 'Daniyal',
        niche: 'Bidder',
        bidderId: '',
        startDate: '2026-07-29',
        dealAmount: 5000,
        paymentDate: '2026-07-30',
        dueDate: '2026-08-15',
        status: 'active',
        url: 'google.com',
        notes: 'test',
        createdAt: 'Jul 29, 2026',
        updatedAt: 'Jul 29, 2026',
        proposals: [{
            id: 'pr1',
            date: '2026-07-29',
            link: 'https://upwork.com/job1',
            status: 'submitted',
            paymentType: 'fixed',
            amount: 500,
            hours: 0
          },
          {
            id: 'pr2',
            date: '2026-07-28',
            link: 'https://upwork.com/job2',
            status: 'interviewed',
            paymentType: 'hourly',
            amount: 50,
            hours: 40
          }
        ]
      }]);
      localStorage.setItem('upwork_profiles', JSON.stringify(defaultProfiles));
    }
    // After initialisation, sort by descending ID (newest first)
    const raw = JSON.parse(localStorage.getItem('upwork_profiles') || '[]');
    raw.sort((a, b) => {
      const numA = parseInt(a.id.replace('p', '')) || 0;
      const numB = parseInt(b.id.replace('p', '')) || 0;
      return numB - numA;
    });
    localStorage.setItem('upwork_profiles', JSON.stringify(raw));
  }
  initProfiles();
  const biddersList = JSON.parse(localStorage.getItem('upwork_bidders') || '[]');

  function loadProfiles() {
    const stored = localStorage.getItem('upwork_profiles');
    return stored ? JSON.parse(stored) : [];
  }
  let profiles = loadProfiles();
  let selectedProfileId = null;
  let historyProfileId = null;

  function saveProfilesToStorage() {
    localStorage.setItem('upwork_profiles', JSON.stringify(profiles));
    syncProfilesToExcel();
  }

  function syncProfilesToExcel() {
    fetch('includes/save_profiles.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(profiles)
    }).then(res => res.json()).then(data => {
      if (!data.success) console.warn('Excel sync (profiles) failed:', data);
    }).catch(err => console.warn('Excel sync (profiles) failed:', err));
  }

  function closeModal(id) {
    document.getElementById(id).classList.remove('open');
  }
  document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', function(e) {
      if (e.target === this) this.classList.remove('open');
    });
  });

  function getStatusClass(status) {
    const map = {
      'submitted': 'badge-blue',
      'outbid': 'badge-red',
      'cancelled': 'badge-gray',
      'viewed': 'badge-yellow',
      'interviewed': 'badge-purple',
      'closed': 'badge-green'
    };
    return map[status] || 'badge-gray';
  }

  function getBidderName(id) {
    const b = biddersList.find(x => x.id === id);
    return b ? b.name : 'Unassigned';
  }

  function renderAllProfiles() {
    const grid = document.getElementById('profiles-grid');
    if (profiles.length === 0) {
      grid.innerHTML =
        '<div style="color:var(--text3);text-align:center;padding:30px;grid-column:1/-1;">No profiles added yet.</div>';
      return;
    }
    grid.innerHTML = profiles.map(p => `
      <div class="profile-card" id="profile-card-${p.id}">
        <div class="profile-top"><div><div class="profile-name">${p.name}</div></div><span class="badge ${p.status === 'active' ? 'badge-green' : 'badge-yellow'}">${p.status}</span></div>
        <div class="profile-meta-grid">
          <div class="profile-meta-item">Start Date <strong>${p.startDate || '—'}</strong></div>
          <div class="profile-meta-item">Deal Amount <strong>$${p.dealAmount || 0}</strong></div>
          <div class="profile-meta-item">Payment Date <strong>${p.paymentDate || '—'}</strong></div>
          <div class="profile-meta-item">Due Date <strong>${p.dueDate || '—'}</strong></div>
          <div class="profile-meta-item">Bidder <strong>${getBidderName(p.bidderId)}</strong></div>
          <div class="profile-meta-item">Total Proposals <strong>${p.proposals ? p.proposals.length : 0}</strong></div>
          <div class="profile-meta-item">Created <strong>${p.createdAt || '—'}</strong></div>
        </div>
        <div class="profile-actions"><button class="btn btn-ghost btn-sm" onclick="openDetails('${p.id}')">Details</button></div>
      </div>
    `).join('');
  }

  function openAddProfile() {
    document.getElementById('edit-profile-id').value = '';
    document.getElementById('add-modal-title').textContent = 'Add Profile';
    document.getElementById('f-name').value = '';
    document.getElementById('f-niche').value = '';
    document.getElementById('f-bidder').value = '';
    document.getElementById('f-start-date').value = '';
    document.getElementById('f-deal-amount').value = '';
    document.getElementById('f-payment-date').value = '';
    document.getElementById('f-due-date').value = '';
    document.getElementById('f-status').value = 'active';
    document.getElementById('f-url').value = '';
    document.getElementById('f-notes').value = '';
    const sel = document.getElementById('f-bidder');
    sel.innerHTML = '<option value="">-- Unassigned --</option>';
    biddersList.forEach(b => {
      sel.innerHTML += `<option value="${b.id}">${b.name}</option>`;
    });
    document.getElementById('modal-add-profile').classList.add('open');
  }

  function saveProfile() {
    const name = document.getElementById('f-name').value.trim();
    const niche = document.getElementById('f-niche').value.trim();
    if (!name || !niche) {
      alert('Please fill in Profile Name and Niche.');
      return;
    }
    const editId = document.getElementById('edit-profile-id').value;
    const isEdit = editId !== '';
    const dateNow = new Date().toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric'
    });
    const data = {
      name: name,
      niche: niche,
      bidderId: document.getElementById('f-bidder').value,
      startDate: document.getElementById('f-start-date').value,
      dealAmount: parseFloat(document.getElementById('f-deal-amount').value) || 0,
      paymentDate: document.getElementById('f-payment-date').value,
      dueDate: document.getElementById('f-due-date').value,
      status: document.getElementById('f-status').value,
      url: document.getElementById('f-url').value.trim(),
      notes: document.getElementById('f-notes').value.trim(),
      updatedAt: dateNow
    };
    if (isEdit) {
      const idx = profiles.findIndex(p => p.id === editId);
      if (idx > -1) {
        const existingProposals = profiles[idx].proposals || [];
        profiles[idx] = {
          ...profiles[idx],
          ...data,
          proposals: existingProposals
        };
      }
      closeModal('modal-add-profile');
      closeModal('modal-profile-detail');
    } else {
      data.id = 'p' + Date.now();
      data.createdAt = dateNow;
      data.proposals = [];
      profiles.unshift(data);   // 👈 new profile goes to top
      closeModal('modal-add-profile');
    }
    saveProfilesToStorage();
    renderAllProfiles();
  }

  function openDetails(id) {
    const profile = profiles.find(p => p.id === id);
    if (!profile) return;
    selectedProfileId = id;
    document.getElementById('detail-title').textContent = profile.name;
    document.getElementById('d-niche').textContent = profile.niche;
    document.getElementById('d-status').innerHTML =
      `<span class="badge ${profile.status === 'active' ? 'badge-green' : 'badge-yellow'}">${profile.status}</span>`;
    document.getElementById('d-start-date').textContent = profile.startDate || '—';
    document.getElementById('d-deal-amount').textContent = profile.dealAmount ? '$' + profile.dealAmount : '—';
    document.getElementById('d-payment-date').textContent = profile.paymentDate || '—';
    document.getElementById('d-due-date').textContent = profile.dueDate || '—';
    document.getElementById('d-bidder').textContent = getBidderName(profile.bidderId);
    document.getElementById('d-total-proposals').textContent = profile.proposals ? profile.proposals.length : 0;
    const urlEl = document.getElementById('d-url');
    if (profile.url) {
      urlEl.innerHTML =
        `<a href="${profile.url}" target="_blank" style="color:var(--blue);text-decoration:underline;">${profile.url}</a>`;
    } else {
      urlEl.textContent = '—';
    }
    document.getElementById('d-notes').textContent = profile.notes || '—';
    document.getElementById('d-created').textContent = 'Created ' + (profile.createdAt || '—');
    document.getElementById('d-updated').textContent = 'Updated ' + (profile.updatedAt || '—');
    const historyContainer = document.getElementById('detail-history-list');
    const proposals = profile.proposals || [];
    if (proposals.length === 0) {
      historyContainer.innerHTML =
        '<tr><td colspan="5" style="text-align:center;padding:15px;color:var(--text3);">No proposals logged yet.</td></tr>';
    } else {
      historyContainer.innerHTML = proposals.map((pr, index) => {
        let typeDisplay = pr.paymentType === 'hourly' ? 'Hourly' : pr.paymentType === 'fixed' ? 'Fixed' : '—';
        let detailDisplay = '—';
        if (pr.paymentType === 'hourly') detailDisplay = `$${pr.amount || 0}/hr (${pr.hours || 0}h)`;
        else if (pr.paymentType === 'fixed') detailDisplay = `$${pr.amount || 0}`;
        return `<tr><td>${index + 1}</td><td>${pr.date || '—'}</td><td><span class="badge ${getStatusClass(pr.status)}">${pr.status}</span></td><td>${typeDisplay}</td><td>${detailDisplay}</td></tr>`;
      }).join('');
    }
    document.getElementById('modal-profile-detail').classList.add('open');
  }

  function deleteFromDetail() {
    if (!selectedProfileId) return;
    if (!confirm('Delete this profile?')) return;
    profiles = profiles.filter(p => p.id !== selectedProfileId);
    saveProfilesToStorage();
    closeModal('modal-profile-detail');
    renderAllProfiles();
  }

  function openHistoryModal(id) {
    historyProfileId = id;
    document.getElementById('history-profile-id').value = id;
    document.getElementById('edit-proposal-id').value = '';
    document.getElementById('h-date').value = new Date().toISOString().slice(0, 10);
    document.getElementById('h-link').value = '';
    document.getElementById('h-status').value = 'submitted';
    document.getElementById('h-payment-type').value = 'fixed';
    document.getElementById('h-amount').value = '';
    document.getElementById('h-hours').value = '';
    document.getElementById('hours-group').style.display = 'none';
    renderProposalList();
    document.getElementById('modal-proposal-history').classList.add('open');
  }

  function togglePaymentFields() {
    const type = document.getElementById('h-payment-type').value;
    const hoursGroup = document.getElementById('hours-group');
    if (type === 'hourly') {
      hoursGroup.style.display = 'block';
    } else {
      hoursGroup.style.display = 'none';
      document.getElementById('h-hours').value = '';
    }
  }

  function saveProposal() {
    const profile = profiles.find(p => p.id === historyProfileId);
    if (!profile) return;
    if (!profile.proposals) profile.proposals = [];
    const editId = document.getElementById('edit-proposal-id').value;
    const date = document.getElementById('h-date').value;
    const link = document.getElementById('h-link').value.trim();
    const status = document.getElementById('h-status').value;
    const paymentType = document.getElementById('h-payment-type').value;
    const amount = parseFloat(document.getElementById('h-amount').value) || 0;
    const hours = parseInt(document.getElementById('h-hours').value) || 0;
    if (!date) {
      alert('Please select a Proposal Date.');
      return;
    }
    const payload = {
      date,
      link,
      status,
      paymentType,
      amount,
      hours
    };
    if (editId) {
      const idx = profile.proposals.findIndex(p => p.id === editId);
      if (idx > -1) {
        profile.proposals[idx] = {
          ...profile.proposals[idx],
          ...payload
        };
      }
    } else {
      payload.id = 'pr' + Date.now();
      profile.proposals.push(payload);
    }
    profile.updatedAt = new Date().toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric'
    });
    saveProfilesToStorage();
    document.getElementById('edit-proposal-id').value = '';
    document.getElementById('h-date').value = new Date().toISOString().slice(0, 10);
    document.getElementById('h-link').value = '';
    document.getElementById('h-status').value = 'submitted';
    document.getElementById('h-payment-type').value = 'fixed';
    document.getElementById('h-amount').value = '';
    document.getElementById('h-hours').value = '';
    document.getElementById('hours-group').style.display = 'none';
    renderProposalList();
    renderAllProfiles();
  }

  function renderProposalList() {
    const profile = profiles.find(p => p.id === historyProfileId);
    const container = document.getElementById('proposal-list-container');
    const proposals = profile ? profile.proposals : [];
    if (proposals.length === 0) {
      container.innerHTML =
        '<tr><td colspan="5" style="text-align:center;padding:15px;color:var(--text3);">No proposals yet.</td></tr>';
      return;
    }
    container.innerHTML = proposals.map(pr => {
      let typeDisplay = pr.paymentType === 'hourly' ? 'Hourly' : pr.paymentType === 'fixed' ? 'Fixed' : '—';
      let detailDisplay = '—';
      if (pr.paymentType === 'hourly') detailDisplay = `$${pr.amount}/hr (${pr.hours}h)`;
      else if (pr.paymentType === 'fixed') detailDisplay = `$${pr.amount}`;
      return `<tr><td>${pr.date || '—'}</td><td><span class="badge ${getStatusClass(pr.status)}">${pr.status}</span></td><td>${typeDisplay}</td><td>${detailDisplay}</td><td><button class="btn btn-ghost btn-sm" onclick="editProposalRow('${pr.id}')">✏️</button><button class="btn btn-danger btn-sm" onclick="deleteProposalRow('${pr.id}')">🗑️</button></td></tr>`;
    }).join('');
  }

  function editProposalRow(id) {
    const profile = profiles.find(p => p.id === historyProfileId);
    if (!profile) return;
    const proposal = profile.proposals.find(p => p.id === id);
    if (!proposal) return;
    document.getElementById('edit-proposal-id').value = proposal.id;
    document.getElementById('h-date').value = proposal.date || '';
    document.getElementById('h-link').value = proposal.link || '';
    document.getElementById('h-status').value = proposal.status || 'submitted';
    document.getElementById('h-payment-type').value = proposal.paymentType || 'fixed';
    document.getElementById('h-amount').value = proposal.amount || '';
    document.getElementById('h-hours').value = proposal.hours || '';
    togglePaymentFields();
  }

  function deleteProposalRow(id) {
    if (!confirm('Delete this proposal entry?')) return;
    const profile = profiles.find(p => p.id === historyProfileId);
    if (!profile) return;
    profile.proposals = profile.proposals.filter(p => p.id !== id);
    profile.updatedAt = new Date().toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric'
    });
    saveProfilesToStorage();
    renderProposalList();
    renderAllProfiles();
  }
  const navPageTitle = document.getElementById('page-title');
  if (navPageTitle) navPageTitle.textContent = 'Profiles';
  const navPageBread = document.getElementById('page-bread');
  if (navPageBread) navPageBread.textContent = 'System / Profiles';
  renderAllProfiles();
</script>

</html>