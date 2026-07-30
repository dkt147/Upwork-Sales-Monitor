<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payments</title>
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

  .grid-2 {
    display: grid;
    grid-template-columns: 1.2fr 1.8fr;
    gap: 16px;
  }

  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow);
  }

  .card-title {
    font-size: 11px;
    font-weight: 700;
    color: var(--text2);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 16px;
  }

  .payment-status-item {
    display: flex;
    flex-direction: column;
    padding: 14px 18px;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 8px;
    margin-bottom: 14px;
  }

  .payment-top-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
  }

  .payment-left {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .payment-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
    background: #e5e7eb;
    color: #1f2937;
    flex-shrink: 0;
  }

  .payment-name {
    font-size: 15px;
    font-weight: 600;
  }

  .payment-meta {
    color: var(--text2);
    font-size: 12px;
    margin-top: 2px;
  }

  .payment-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: var(--accentbg);
    color: var(--accent);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
  }

  .assigned-bidder {
    margin-top: 8px;
    font-size: 12px;
    color: var(--text3);
  }

  .assigned-bidder strong {
    color: var(--text2);
  }

  .table-wrap {
    overflow-x: auto;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }

  th {
    text-align: left;
    padding: 12px 14px;
    color: var(--text2);
    font-weight: 700;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    border-bottom: 1px solid var(--border);
  }

  td {
    padding: 12px 14px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
    color: var(--text);
  }

  tr:last-child td {
    border-bottom: none;
  }

  tr:hover td {
    background: var(--surface2);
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

  .badge-red {
    background: var(--redbg);
    color: var(--red);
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
    max-width: 540px;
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

  @media (max-width: 900px) {
    .grid-2 {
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
        <div class="page active" id="page-payments">
          <div class="page-header">
            <div>
              <div class="page-title">Payments</div>
              <div class="page-sub">Profile salaries and payment history</div>
            </div>
            <button class="btn btn-primary" onclick="openLogPayment()">+ Log Payment</button>
          </div>
          <div class="grid-2">
            <div class="card">
              <div class="card-title">This Month's Status</div>
              <div id="this-month-status"></div>
            </div>
            <div class="card">
              <div class="card-title">Payment History</div>
              <div class="table-wrap">
                <table>
                  <thead>
                    <tr>
                      <th>PROFILE</th>
                      <th>MONTH</th>
                      <th>AMOUNT</th>
                      <th>DUE DATE</th>
                      <th>PAID DATE</th>
                      <th>STATUS</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody id="payment-history-body"></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php include 'includes/footer.php'; ?>
    </div>
  </div>
  <div class="modal-overlay" id="modal-add-payment">
    <div class="modal-box">
      <div class="modal-header">
        <div class="modal-title" id="payment-modal-title">Log Payment</div><button class="modal-close"
          onclick="closeModal('modal-add-payment')">×</button>
      </div>
      <input type="hidden" id="edit-payment-id">
      <div class="form-group"><label class="form-label">Profile *</label><select class="form-control" id="f-profile">
          <option value="">-- Select Profile --</option>
        </select></div>
      <div class="form-row-2">
        <div class="form-group"><label class="form-label">Amount (USD) *</label><input type="number"
            class="form-control" id="f-amount" placeholder="e.g. 5000" min="0"></div>
        <div class="form-group"><label class="form-label">Month</label><input type="month" class="form-control"
            id="f-month"></div>
      </div>
      <div class="form-row-2">
        <div class="form-group"><label class="form-label">Due Date</label><input type="date" class="form-control"
            id="f-due-date"></div>
        <div class="form-group"><label class="form-label">Status</label><select class="form-control" id="f-status">
            <option value="paid">Paid</option>
            <option value="pending">Pending</option>
            <option value="overdue">Overdue</option>
          </select></div>
      </div>
      <div class="form-group"><label class="form-label">Paid Date (if paid)</label><input type="date"
          class="form-control" id="f-paid-date"></div>
      <div class="form-group"><label class="form-label">Notes</label><textarea class="form-control" id="f-notes"
          placeholder="Payment method, reference, etc."></textarea></div>
      <div class="modal-actions"><button class="btn btn-ghost"
          onclick="closeModal('modal-add-payment')">Cancel</button><button class="btn btn-primary"
          onclick="savePayment()">Save Payment</button></div>
    </div>
  </div>
</body>
<script>
  function initPayments() {
    if (!localStorage.getItem('upwork_profile_payments')) {
      const defaultPayments = [{
        id: 'pay1',
        profileId: 'p1',
        amount: 5000,
        month: '2026-07',
        dueDate: '2026-07-15',
        paidDate: '2026-07-15',
        status: 'paid',
        notes: ''
      }];
      localStorage.setItem('upwork_profile_payments', JSON.stringify(defaultPayments));
    }
  }
  initPayments();

  function loadBidders() {
    const stored = localStorage.getItem('upwork_bidders');
    return stored ? JSON.parse(stored) : [];
  }

  function loadProfiles() {
    const stored = localStorage.getItem('upwork_profiles');
    return stored ? JSON.parse(stored) : [];
  }

  function loadPayments() {
    const stored = localStorage.getItem('upwork_profile_payments');
    return stored ? JSON.parse(stored) : [];
  }
  let bidders = loadBidders();
  let profiles = loadProfiles();
  let payments = loadPayments();

  function savePaymentsToStorage() {
    localStorage.setItem('upwork_profile_payments', JSON.stringify(payments));
  }

  function closeModal(id) {
    document.getElementById(id).classList.remove('open');
  }
  document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', function(e) {
      if (e.target === this) this.classList.remove('open');
    });
  });

  function getProfileName(id) {
    const p = profiles.find(x => x.id === id);
    return p ? p.name : 'Unknown Profile';
  }

  function getBidderName(id) {
    const b = bidders.find(x => x.id === id);
    return b ? b.name : 'Unassigned';
  }

  function getAvatar(name) {
    return name.charAt(0).toUpperCase();
  }

  function formatCurrency(amount) {
    return '$' + Number(amount).toLocaleString();
  }

  function formatDate(dateStr) {
    if (!dateStr) return '—';
    const d = new Date(dateStr + 'T12:00:00');
    return d.toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric'
    });
  }

  function formatMonth(monthStr) {
    if (!monthStr) return '—';
    const [y, m] = monthStr.split('-');
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    return months[parseInt(m) - 1] + ' ' + y;
  }

  function renderStatusCards() {
    const container = document.getElementById('this-month-status');
    if (profiles.length === 0) {
      container.innerHTML =
        `<div style="color:var(--text3); text-align:center; padding:20px;">No profiles available.</div>`;
      return;
    }
    const thisMonth = new Date().toISOString().slice(0, 7);
    container.innerHTML = profiles.map(p => {
      const assignedBidder = bidders.find(b => b.id === p.bidderId);
      const loggedPayment = payments.find(pay => pay.profileId === p.id && pay.month === thisMonth);
      return `<div class="payment-status-item"><div class="payment-top-row"><div class="payment-left"><div class="payment-avatar">${getAvatar(p.name)}</div><div><div class="payment-name">${p.name}</div><div class="payment-meta">${p.niche || 'General'}</div></div></div>${loggedPayment ? `<div class="payment-status-badge" style="${loggedPayment.status === 'pending' ? 'background:var(--yellowbg); color:var(--yellow);' : loggedPayment.status === 'overdue' ? 'background:var(--redbg); color:var(--red);' : ''}">${loggedPayment.status === 'paid' ? '✓' : ''} ${loggedPayment.status.charAt(0).toUpperCase() + loggedPayment.status.slice(1)}</div>` : `<div class="payment-status-badge" style="background:var(--surface); color:var(--text3); border:1px solid var(--border);">No Record</div>`}</div><div class="assigned-bidder">Bidder: <strong>${assignedBidder ? assignedBidder.name : 'Unassigned'}</strong></div></div>`;
    }).join('');
  }

  function renderPaymentHistory() {
    const tbody = document.getElementById('payment-history-body');
    if (payments.length === 0) {
      tbody.innerHTML =
        `<tr><td colspan="7" style="text-align:center;padding:20px;color:var(--text3);">No payment records yet.</td></tr>`;
      return;
    }
    const sorted = [...payments].sort((a, b) => (b.month || '').localeCompare(a.month || ''));
    tbody.innerHTML = sorted.map(pay =>
      `<tr><td><strong>${getProfileName(pay.profileId)}</strong></td><td>${formatMonth(pay.month)}</td><td><strong>${formatCurrency(pay.amount)}</strong></td><td>${formatDate(pay.dueDate)}</td><td>${pay.paidDate ? formatDate(pay.paidDate) : '—'}</td><td><span class="badge ${pay.status === 'paid' ? 'badge-green' : pay.status === 'pending' ? 'badge-yellow' : 'badge-red'}">${pay.status}</span></td><td><div style="display:flex;gap:4px;"><button class="btn btn-ghost btn-sm" onclick="editPayment('${pay.id}')">✏️</button><button class="btn btn-danger btn-sm" onclick="deletePayment('${pay.id}')">🗑️</button></div></td></tr>`
    ).join('');
  }

  function openLogPayment() {
    document.getElementById('edit-payment-id').value = '';
    document.getElementById('payment-modal-title').textContent = 'Log Payment';
    const select = document.getElementById('f-profile');
    select.innerHTML = '<option value="">-- Select Profile --</option>';
    profiles.forEach(p => {
      select.innerHTML += `<option value="${p.id}">${p.name}</option>`;
    });
    const today = new Date().toISOString().slice(0, 10);
    const thisMonth = today.slice(0, 7);
    document.getElementById('f-month').value = thisMonth;
    document.getElementById('f-due-date').value = today;
    document.getElementById('f-paid-date').value = '';
    document.getElementById('f-amount').value = '';
    document.getElementById('f-status').value = 'paid';
    document.getElementById('f-notes').value = '';
    document.getElementById('modal-add-payment').classList.add('open');
  }

  function editPayment(id) {
    const pay = payments.find(p => p.id === id);
    if (!pay) return;
    document.getElementById('edit-payment-id').value = pay.id;
    document.getElementById('payment-modal-title').textContent = 'Edit Payment';
    const select = document.getElementById('f-profile');
    select.innerHTML = '<option value="">-- Select Profile --</option>';
    profiles.forEach(p => {
      select.innerHTML += `<option value="${p.id}">${p.name}</option>`;
    });
    select.value = pay.profileId;
    document.getElementById('f-amount').value = pay.amount;
    document.getElementById('f-month').value = pay.month;
    document.getElementById('f-due-date').value = pay.dueDate;
    document.getElementById('f-status').value = pay.status;
    document.getElementById('f-paid-date').value = pay.paidDate || '';
    document.getElementById('f-notes').value = pay.notes || '';
    document.getElementById('modal-add-payment').classList.add('open');
  }

  function savePayment() {
    const profileId = document.getElementById('f-profile').value;
    const amount = parseFloat(document.getElementById('f-amount').value);
    const editId = document.getElementById('edit-payment-id').value;
    const isEdit = editId !== '';
    if (!profileId || !amount) {
      alert('Please select a Profile and enter an Amount.');
      return;
    }
    const data = {
      profileId: profileId,
      amount: amount,
      month: document.getElementById('f-month').value,
      dueDate: document.getElementById('f-due-date').value,
      paidDate: document.getElementById('f-paid-date').value,
      status: document.getElementById('f-status').value,
      notes: document.getElementById('f-notes').value.trim()
    };
    if (isEdit) {
      const idx = payments.findIndex(p => p.id === editId);
      if (idx > -1) {
        payments[idx] = {
          ...payments[idx],
          ...data
        };
      }
    } else {
      data.id = 'pay' + Date.now();
      payments.push(data);
    }
    savePaymentsToStorage();
    closeModal('modal-add-payment');
    renderStatusCards();
    renderPaymentHistory();
  }

  function deletePayment(id) {
    if (!confirm('Delete this payment record?')) return;
    payments = payments.filter(p => p.id !== id);
    savePaymentsToStorage();
    renderStatusCards();
    renderPaymentHistory();
  }
  document.getElementById('page-title').textContent = 'Payments';
  document.getElementById('page-bread').textContent = 'System / Payments';
  renderStatusCards();
  renderPaymentHistory();
</script>

</html>