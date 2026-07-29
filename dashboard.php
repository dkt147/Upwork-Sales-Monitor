<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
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

  .stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px;
  }

  .stat-label {
    font-size: 11px;
    color: var(--text2);
    font-weight: 600;
  }

  .stat-value {
    font-size: 26px;
    font-weight: 700;
    margin-top: 4px;
  }

  .stat-sub {
    font-size: 11px;
    color: var(--text3);
    margin-top: 2px;
  }

  .stat-green .stat-value {
    color: var(--accent);
  }

  .stat-blue .stat-value {
    color: var(--blue);
  }

  .stat-purple .stat-value {
    color: var(--purple);
  }

  .stat-red .stat-value {
    color: var(--red);
  }

  .grid-4 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 16px;
  }

  .section-row {
    display: flex;
    gap: 14px;
    margin-bottom: 14px;
  }

  .section-row>* {
    flex: 1;
  }

  .progress-bar {
    height: 4px;
    background: var(--surface2);
    border-radius: 2px;
    overflow: hidden;
    margin-top: 5px;
  }

  .progress-fill {
    height: 100%;
    background: var(--accent);
    border-radius: 2px;
  }

  .payment-due {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 13px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 7px;
  }

  .payment-due.overdue {
    border-color: var(--red);
    background: var(--redbg);
  }

  .payment-due.due-soon {
    border-color: var(--yellow);
    background: var(--yellowbg);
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

  .badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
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

  .badge-gray {
    background: var(--surface2);
    color: var(--text2);
  }

  .alert {
    border-radius: 8px;
    padding: 11px 14px;
    font-size: 13px;
    margin-bottom: 8px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }

  .alert-red {
    background: var(--redbg);
    border: 1px solid var(--red);
    color: var(--red);
  }

  .alert-yellow {
    background: var(--yellowbg);
    border: 1px solid var(--yellow);
    color: var(--yellow);
  }

  @media (max-width: 900px) {
    .grid-4 {
      grid-template-columns: repeat(2, 1fr);
    }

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
        <div class="page active" id="page-dashboard">
          <div style="margin-bottom:16px;font-size:20px;font-weight:700;">Dashboard</div>

          <div id="reminders-area"></div>

          <div class="grid-4" id="stat-cards"></div>

          <div class="section-row">
            <div class="card" style="flex:1.4" id="profile-performance-card">
              <div class="card-title">Profile Performance</div>
              <div id="dash-profiles"></div>
            </div>
            <div class="card" style="flex:1" id="bidder-overview-card">
              <div class="card-title">Bidder Overview</div>
              <div id="dash-bidders"></div>
            </div>
          </div>

          <div class="section-row">
            <div class="card" style="flex:1" id="upcoming-payments-card">
              <div class="card-title">⏰ Upcoming Payments</div>
              <div id="dash-payments"></div>
            </div>
            <div class="card" style="flex:1" id="todos-card">
              <div class="card-title">✅ Today's Todos</div>
              <div id="dash-todos"></div>
            </div>
          </div>

        </div>
      </div>
      <?php include 'includes/footer.php'; ?>
    </div>
  </div>
</body>
<script>
  document.getElementById('page-title').textContent = 'Dashboard';
  document.getElementById('page-bread').textContent = 'Home / Dashboard';
  /* ============================================================
   * FETCH DATA FROM LOCALSTORAGE (Linking all 4 apps)
   * ============================================================ */
  const profiles = JSON.parse(localStorage.getItem('upwork_profiles') || '[]');
  const bidders = JSON.parse(localStorage.getItem('upwork_bidders') || '[]');
  const payments = JSON.parse(localStorage.getItem('upwork_profile_payments') || '[]');
  const plannerState = JSON.parse(localStorage.getItem('upwork_planner') || '{"notes":{},"todos":{}}');
  // Helpers
  const todayStr = new Date().toISOString().slice(0, 10);
  const thisMonth = todayStr.slice(0, 7);

  function getBidderName(id) {
    const b = bidders.find(x => x.id === id);
    return b ? b.name : 'Unassigned';
  }

  function getAvatar(name) {
    return name.charAt(0).toUpperCase();
  }

  function getOrdinal(n) {
    if (!n) return '—';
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

  function formatDate(dateStr) {
    if (!dateStr) return '—';
    const d = new Date(dateStr + 'T12:00:00');
    return d.toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric'
    });
  }

  function daysUntil(dateStr) {
    if (!dateStr) return null;
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const d = new Date(dateStr + 'T12:00:00');
    return Math.round((d - today) / 86400000);
  }

  function getStatusClass(s) {
    const m = {
      'paid': 'badge-green',
      'pending': 'badge-yellow',
      'overdue': 'badge-red'
    };
    return m[s] || 'badge-gray';
  }
  // 1. Stats
  const totalProposals = profiles.reduce((sum, p) => sum + (p.proposals ? p.proposals.length : 0), 0);
  const activeProfiles = profiles.filter(p => p.status === 'active').length;
  const teamSize = bidders.length;
  const pendingPaymentsThisMonth = payments.filter(p => p.month === thisMonth && p.status !== 'paid');
  const totalMonthlyPayroll = bidders.reduce((sum, b) => sum + (b.salary || 0), 0);
  document.getElementById('stat-cards').innerHTML = `
    <div class="stat-card stat-green"><div class="stat-label">Total Proposals</div><div class="stat-value">${totalProposals}</div><div class="stat-sub">across ${profiles.length} profile(s)</div></div>
    <div class="stat-card stat-blue"><div class="stat-label">Active Profiles</div><div class="stat-value">${activeProfiles}</div><div class="stat-sub">${profiles.length - activeProfiles} paused/other</div></div>
    <div class="stat-card stat-purple"><div class="stat-label">Team Size</div><div class="stat-value">${teamSize}</div><div class="stat-sub">bidder(s)</div></div>
    <div class="stat-card stat-red"><div class="stat-label">Payments Pending</div><div class="stat-value">${pendingPaymentsThisMonth.length}</div><div class="stat-sub">$${totalMonthlyPayroll.toLocaleString()}/mo payroll</div></div>
  `;
  // 2. Profile Performance
  const sortedProfiles = [...profiles].sort((a, b) => (b.proposals ? b.proposals.length : 0) - (a.proposals ? a
    .proposals.length : 0));
  const maxProposals = sortedProfiles.length > 0 ? Math.max(...sortedProfiles.map(p => p.proposals ? p.proposals
    .length : 0), 1) : 1;
  document.getElementById('dash-profiles').innerHTML = profiles.length === 0 ?
    '<div style="color:var(--text3);text-align:center;padding:12px;">No profiles yet.</div>' :
    sortedProfiles.slice(0, 4).map(p => `
      <div style="margin-bottom:12px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;">
          <div><span style="font-size:13px;font-weight:600">${p.name}</span><span style="color:var(--text3);font-size:11px;margin-left:6px">${p.niche}</span></div>
          <div style="display:flex;align-items:center;gap:7px"><strong style="color:var(--accent)">${p.proposals ? p.proposals.length : 0}</strong><span class="badge ${p.status === 'active' ? 'badge-green' : 'badge-yellow'}">${p.status}</span></div>
        </div>
        <div class="progress-bar"><div class="progress-fill" style="width:${Math.round(((p.proposals ? p.proposals.length : 0) / maxProposals) * 100)}%"></div></div>
      </div>
    `).join('');
  // 3. Bidder Overview
  document.getElementById('dash-bidders').innerHTML = bidders.length === 0 ?
    '<div style="color:var(--text3);text-align:center;padding:12px;">No bidders added yet.</div>' :
    bidders.map(b => {
      const assigned = profiles.filter(p => p.bidderId === b.id);
      const totalBids = assigned.reduce((s, p) => s + (p.proposals ? p.proposals.length : 0), 0);
      const paidThisMonth = payments.find(p => p.month === thisMonth && p.status === 'paid' && profiles.some(pr => pr
        .bidderId === b.id && pr.id === p.profileId));
      return `
        <div style="display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid var(--border);">
          <div class="avatar av-green">${getAvatar(b.name)}</div>
          <div style="flex:1"><div style="font-size:13px;font-weight:600">${b.name}</div><div style="color:var(--text3);font-size:11px">${assigned.length} profile(s) · ${totalBids} total bids</div></div>
          <span class="badge ${paidThisMonth ? 'badge-green' : 'badge-yellow'}">${paidThisMonth ? '✓ Paid' : 'Pending'}</span>
        </div>
      `;
    }).join('');
  // 4. Upcoming Payments (for Bidders / Profiles)
  const upcomingPayments = bidders.filter(b => {
    const assigned = profiles.filter(p => p.bidderId === b.id);
    // Check if any payment for this bidder's profiles is missing or pending for this month
    const hasPayment = assigned.some(p => payments.find(pay => pay.profileId === p.id && pay.month === thisMonth));
    return assigned.length > 0 && !hasPayment;
  });
  document.getElementById('dash-payments').innerHTML = upcomingPayments.length === 0 ?
    '<div style="color:var(--text3);padding:12px;">All payments up to date! 🎉</div>' :
    upcomingPayments.slice(0, 4).map(b => {
      const days = daysUntil(
      null); // Can't show due date if payDay is not linked to a specific date for all profiles. 
      // For simplicity, we show "Pending".
      return `
        <div class="payment-due due-soon" style="margin-bottom:6px;">
          <div style="flex:1"><strong>${b.name}</strong><div style="color:var(--text3);font-size:11px">$${b.salary || 0} · Pending this month</div></div>
          <button class="btn btn-ghost" style="background:var(--surface2);border:1px solid var(--border);color:var(--text);padding:4px 10px;border-radius:6px;font-size:11px;cursor:pointer;pointer-events:none;">Log Payment</button>
        </div>
      `;
    }).join('');
  // 5. Today's Todos
  const todosToday = plannerState.todos[todayStr] || [];
  const doneTodos = todosToday.filter(t => t.done);
  document.getElementById('dash-todos').innerHTML = todosToday.length === 0 ?
    '<div style="color:var(--text3);padding:12px;">No tasks for today. <a href="bookings.php" style="color:var(--blue);font-size:12px;text-decoration:none;">Open planner →</a></div>' :
    todosToday.slice(0, 4).map(t => `
      <div style="display:flex;align-items:center;gap:8px;padding:7px 0;border-bottom:1px solid var(--border);">
        <span>${t.priority === 'high' ? '🔴' : t.priority === 'med' ? '🟡' : '🟢'}</span>
        <span style="font-size:13px;flex:1;${t.done ? 'text-decoration:line-through;opacity:0.6;' : ''}">${t.text}</span>
      </div>
    `).join('');
  document.getElementById('reminders-area').innerHTML = (upcomingPayments.length > 0 ?
    `<div class="alert alert-yellow">🔔 Payment pending for ${upcomingPayments.length} bidder(s) this month.</div>` :
    '');
</script>

</html>