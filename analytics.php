<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Analytics</title>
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

  .stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px;
    box-shadow: var(--shadow);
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

  .stat-red .stat-value {
    color: var(--red);
  }

  .grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 14px;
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

  .analytics-row {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
    align-items: center;
  }

  .analytics-label {
    width: 130px;
    font-size: 12px;
    color: var(--text2);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .analytics-bar-bg {
    flex: 1;
    height: 6px;
    background: var(--surface2);
    border-radius: 3px;
    overflow: hidden;
  }

  .analytics-fill {
    height: 100%;
    border-radius: 3px;
    background: var(--accent);
  }

  .analytics-val {
    width: 28px;
    text-align: right;
    font-size: 12px;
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

  .alert-green {
    background: var(--accentbg);
    border: 1px solid var(--accent);
    color: var(--accent);
  }

  .alert-blue {
    background: var(--bluebg);
    border: 1px solid var(--blue);
    color: var(--blue);
  }

  .alert-gray {
    background: var(--surface2);
    border-color: var(--border);
    color: var(--text);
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

  .chart-bars {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    height: 80px;
  }

  .chart-bar-wrap {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 3px;
    height: 100%;
    justify-content: flex-end;
  }

  .chart-bar {
    width: 100%;
    background: var(--accentbg);
    border-radius: 4px 4px 0 0;
    min-height: 4px;
  }

  .chart-bar-label {
    font-size: 9px;
    color: var(--text3);
    text-align: center;
  }

  .chart-bar-val {
    font-size: 10px;
    color: var(--text2);
  }

  @media (max-width: 900px) {
    .grid-3 {
      grid-template-columns: 1fr;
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
        <div class="page active" id="page-analytics">
          <div style="margin-bottom:16px;font-size:20px;font-weight:700;">Analytics</div>
          <div class="grid-3" style="margin-bottom:14px">
            <div class="stat-card stat-green">
              <div class="stat-label">Avg Proposals / Profile</div>
              <div class="stat-value">0</div>
              <div class="stat-sub">Total: 0</div>
            </div>
            <div class="stat-card stat-blue">
              <div class="stat-label">Monthly Payroll</div>
              <div class="stat-value">$0</div>
              <div class="stat-sub">$0 paid all-time</div>
            </div>
            <div class="stat-card stat-red">
              <div class="stat-label">Unassigned Profiles</div>
              <div class="stat-value">0</div>
              <div class="stat-sub">0 assigned</div>
            </div>
          </div>
          <div class="section-row">
            <div class="card" style="flex:1">
              <div class="card-title">Proposals by Profile</div>
              <div class="chart-bars"></div>
            </div>
            <div class="card" style="flex:1">
              <div class="card-title">Bidder Workload</div>
              <div></div>
            </div>
          </div>
          <div class="section-row">
            <div class="card" style="flex:1">
              <div class="card-title">Profile Status Breakdown</div>
              <div></div>
            </div>
            <div class="card" style="flex:1">
              <div class="card-title">💡 Optimization Tips</div>
              <div></div>
            </div>
          </div>
        </div>
      </div>
      <?php include 'includes/footer.php'; ?>
    </div>
  </div>
</body>
<script>
  function loadData() {
    const profiles = JSON.parse(localStorage.getItem('upwork_profiles') || '[]');
    const bidders = JSON.parse(localStorage.getItem('upwork_bidders') || '[]');
    const payments = JSON.parse(localStorage.getItem('upwork_profile_payments') || '[]');
    return {
      profiles,
      bidders,
      payments
    };
  }

  function getBidderName(id) {
    const b = bidders.find(x => x.id === id);
    return b ? b.name : 'Unassigned';
  }
  const {
    profiles,
    bidders,
    payments
  } = loadData();
  const totalProposals = profiles.reduce((sum, p) => sum + (p.proposals ? p.proposals.length : 0), 0);
  const avgProposals = profiles.length ? (totalProposals / profiles.length).toFixed(1) : '0';
  const monthlyPayroll = bidders.reduce((sum, b) => sum + (b.salary || 0), 0);
  const unassigned = profiles.filter(p => !p.bidderId).length;
  const assigned = profiles.filter(p => p.bidderId).length;
  document.querySelector('.stat-green .stat-value').textContent = avgProposals;
  document.querySelector('.stat-green .stat-sub').textContent = `Total: ${totalProposals}`;
  document.querySelector('.stat-blue .stat-value').textContent = `$${monthlyPayroll.toLocaleString()}`;
  document.querySelector('.stat-blue .stat-sub').textContent =
    `$${(monthlyPayroll * 12).toLocaleString()} paid all-time`;
  document.querySelector('.stat-red .stat-value').textContent = unassigned;
  document.querySelector('.stat-red .stat-sub').textContent = `${assigned} assigned`;
  const chartContainer = document.querySelector('.chart-bars');
  const sorted = [...profiles]
    .filter(p => p.proposals && p.proposals.length > 0)
    .sort((a, b) => (b.proposals ? b.proposals.length : 0) - (a.proposals ? a.proposals.length : 0))
    .slice(0, 5);
  if (sorted.length) {
    const maxCount = Math.max(...sorted.map(p => p.proposals.length));
    chartContainer.innerHTML = sorted.map(p => {
      const count = p.proposals.length;
      const height = Math.max(4, Math.round((count / maxCount) * 70));
      return `
        <div class="chart-bar-wrap">
          <div class="chart-bar-val">${count}</div>
          <div class="chart-bar" style="height:${height}px"></div>
          <div class="chart-bar-label">${p.name}</div>
        </div>
      `;
    }).join('');
  } else {
    chartContainer.innerHTML = `<div style="color:var(--text3);font-size:13px;padding:10px;">No proposals yet</div>`;
  }
  const workloadContainer = document.querySelector('.analytics-row').parentNode;
  const workload = bidders.map(b => {
    const assignedProfiles = profiles.filter(p => p.bidderId === b.id);
    const total = assignedProfiles.reduce((sum, p) => sum + (p.proposals ? p.proposals.length : 0), 0);
    return {
      name: b.name,
      total
    };
  }).sort((a, b) => b.total - a.total);
  if (workload.length) {
    const maxWork = Math.max(...workload.map(w => w.total), 1);
    workloadContainer.innerHTML = workload.map(w => `
      <div class="analytics-row">
        <div class="analytics-label">${w.name}</div>
        <div class="analytics-bar-bg">
          <div class="analytics-fill" style="width:${Math.round((w.total / maxWork) * 100)}%"></div>
        </div>
        <div class="analytics-val">${w.total}</div>
      </div>
    `).join('');
  } else {
    workloadContainer.innerHTML =
      `<div style="color:var(--text3);font-size:13px;padding:10px;">No bidders assigned</div>`;
  }
  const statusCounts = {};
  profiles.forEach(p => {
    const s = p.status || 'unknown';
    statusCounts[s] = (statusCounts[s] || 0) + 1;
  });
  const totalProfiles = profiles.length;
  const statusContainer = document.querySelector('.progress-bar').parentNode;
  const statusColors = {
    active: 'badge-green',
    paused: 'badge-gray',
    optimizing: 'badge-yellow',
    new: 'badge-blue'
  };
  statusContainer.innerHTML = Object.entries(statusCounts).map(([status, count]) => {
    const pct = totalProfiles ? Math.round((count / totalProfiles) * 100) : 0;
    const badgeClass = statusColors[status] || 'badge-gray';
    return `
      <div style="margin-bottom:10px;">
        <div style="display:flex;justify-content:space-between;margin-bottom:3px;">
          <span><span class="badge ${badgeClass}">${status}</span></span>
          <span class="text3" style="font-size:11px;color:var(--text3)">${count} (${pct}%)</span>
        </div>
        <div class="progress-bar" style="height:5px">
          <div class="progress-fill" style="width:${pct}%"></div>
        </div>
      </div>
    `;
  }).join('');
  const tipsContainer = document.querySelector('.alert-blue').parentNode;
  let tips = [];
  const lowBidProfiles = profiles.filter(p => p.proposals && p.proposals.length < 10);
  if (lowBidProfiles.length) {
    tips.push(
      `📈 ${lowBidProfiles.length} profile(s) have fewer than 10 proposals — consider increasing bid frequency.`);
  }
  const pausedProfiles = profiles.filter(p => p.status === 'paused');
  if (pausedProfiles.length) {
    tips.push(`⏸️ ${pausedProfiles.length} profile(s) paused — review and reactivate if ready.`);
  }
  if (!tips.length) {
    tips.push('✅ Everything looks great! Keep up the momentum.');
  }
  tipsContainer.innerHTML = tips.map(t => `
    <div class="alert ${tips.length === 1 && t.startsWith('✅') ? 'alert-green' : t.startsWith('📈') ? 'alert-blue' : 'alert-gray'}" style="margin-bottom:8px;">
      <span style="font-size:15px">${t.slice(0,2)}</span> ${t.slice(3)}
    </div>
  `).join('');
  document.getElementById('page-title').textContent = 'Analytics';
  document.getElementById('page-bread').textContent = 'AI Voice Agent / Analytics';
</script>

</html>