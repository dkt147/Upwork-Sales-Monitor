<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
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

  .card {
    background: var(--surface);
    border-radius: var(--radius);
    padding: 20px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
  }

  .card-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--text2);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .section-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--text);
    margin: 28px 0 14px;
  }

  .badge {
    display: inline-flex;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
  }

  .badge-green {
    background: var(--accentbg);
    color: var(--accent);
  }

  .badge-blue {
    background: var(--bluebg);
    color: var(--blue);
  }

  .badge-purple {
    background: var(--purplebg);
    color: var(--purple);
  }

  .badge-gray {
    background: var(--surface2);
    color: var(--text2);
  }

  /* ---- Top control bar: role switcher + date filter ---- */
  .control-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    align-items: flex-end;
    justify-content: space-between;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px 20px;
    margin-bottom: 24px;
    box-shadow: var(--shadow);
  }

  .control-group {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    align-items: flex-end;
  }

  .control-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .control-field label {
    font-size: 11px;
    font-weight: 700;
    color: var(--text2);
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .control-field select,
  .control-field input[type="date"] {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: var(--surface2);
    color: var(--text);
    font-size: 13px;
    font-family: inherit;
    outline: none;
    min-width: 150px;
  }

  .control-field select:focus,
  .control-field input[type="date"]:focus {
    border-color: var(--accent);
    background: #fff;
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

  /* ---- Profile count cards (matches profile.php / bidder.php card language) ---- */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
  }

  .profile-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px 20px;
    box-shadow: var(--shadow);
  }

  .profile-card-top {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 4px;
  }

  .profile-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-weight: 700;
    flex-shrink: 0;
    background: #e5e7eb;
    color: #1f2937;
  }

  .profile-card-name-wrap {
    flex: 1;
    min-width: 0;
  }

  .profile-name {
    font-size: 16px;
    font-weight: 700;
  }

  .profile-card-niche {
    font-size: 12px;
    color: var(--text2);
    margin-top: 1px;
  }

  .profile-meta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px 16px;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid var(--border);
  }

  .profile-meta-item {
    font-size: 12px;
    color: var(--text2);
  }

  .profile-meta-item strong {
    display: block;
    font-size: 15px;
    font-weight: 700;
    margin-top: 2px;
    color: var(--text);
  }

  .profile-meta-item strong.green {
    color: var(--accent);
  }

  .profile-meta-item strong.yellow {
    color: var(--yellow);
  }

  .profile-meta-item strong.purple {
    color: var(--purple);
  }

  .profile-card-bidder {
    font-size: 12px;
    color: var(--text2);
    margin-top: 10px;
  }

  .profile-card-bidder strong {
    color: var(--text);
  }

  .empty-msg {
    color: var(--text3);
    text-align: center;
    padding: 30px;
    grid-column: 1/-1;
  }

  .filter-active-note {
    font-size: 12px;
    color: var(--accent);
    font-weight: 600;
    margin-bottom: 12px;
  }

  @media (max-width: 1024px) {
    .stats-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (max-width: 640px) {
    .stats-grid {
      grid-template-columns: 1fr;
    }
  }

  /* ---- Leaderboard tables ---- */
  .leaderboard-table-wrap {
    overflow-x: auto;
  }

  .leaderboard-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }

  .leaderboard-table th {
    text-align: left;
    padding: 10px 12px;
    color: var(--text2);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    border-bottom: 2px solid var(--border);
    cursor: pointer;
    user-select: none;
    white-space: nowrap;
  }

  .leaderboard-table th:hover {
    color: var(--text);
  }

  .leaderboard-table th .sort-arrow {
    font-size: 10px;
    margin-left: 4px;
    opacity: 0.4;
  }

  .leaderboard-table th.sorted .sort-arrow {
    opacity: 1;
    color: var(--accent);
  }

  .leaderboard-table td {
    padding: 10px 12px;
    border-bottom: 1px solid var(--border);
    color: var(--text);
  }

  .leaderboard-table tr:last-child td {
    border-bottom: none;
  }

  .rank-cell {
    font-weight: 700;
    color: var(--text3);
    width: 36px;
  }

  .rank-cell.top1 { color: #f59e0b; }
  .rank-cell.top2 { color: #9ca3af; }
  .rank-cell.top3 { color: #b45309; }

  .name-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
  }

  .mini-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--accentbg);
    color: var(--accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
  }

  @media (max-width: 768px) {
    .control-bar {
      flex-direction: column;
      align-items: stretch;
    }
  }
</style>

<body>
  <div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main">
      <?php include 'includes/navbar.php'; ?>
      <div class="content">

        <!-- Role switcher + Date filter -->
        <div class="control-bar">
          <div class="control-group">
            <div class="control-field">
              <label>Logged in as</label>
              <select id="role-select">
                <option value="admin">👑 Admin</option>
                <option value="sales">🧑 Sales Person</option>
              </select>
            </div>
            <div class="control-field" id="sales-person-field" style="display:none;">
              <label>Select Your Name</label>
              <select id="sales-person-select"></select>
            </div>
          </div>
          <div class="control-group">
            <div class="control-field">
              <label>From Date</label>
              <input type="date" id="filter-date-from">
            </div>
            <div class="control-field">
              <label>To Date</label>
              <input type="date" id="filter-date-to">
            </div>
            <button class="btn btn-primary" onclick="applyFilters()">Apply Filter</button>
            <button class="btn btn-ghost" onclick="resetFilters()">Reset</button>
          </div>
        </div>

        <!-- Profile count cards -->
        <div class="section-title">Profile Performance</div>
        <div class="filter-active-note" id="filter-active-note" style="display:none;"></div>
        <div class="stats-grid" id="profile-stats-grid"></div>

        <!-- Sales Person Leaderboard -->
        <div class="section-title">🏆 Sales Person Leaderboard</div>
        <div class="card">
          <div class="leaderboard-table-wrap">
            <table class="leaderboard-table" id="sales-leaderboard-table">
              <thead>
                <tr>
                  <th style="cursor:default;"></th>
                  <th data-sort="name">Name of Sales Person <span class="sort-arrow">▲▼</span></th>
                  <th data-sort="total">Total Proposals <span class="sort-arrow">▲▼</span></th>
                  <th data-sort="viewed">Viewed Proposals <span class="sort-arrow">▲▼</span></th>
                  <th data-sort="interviewed">Interviewed <span class="sort-arrow">▲▼</span></th>
                  <th data-sort="closed">Closed <span class="sort-arrow">▲▼</span></th>
                </tr>
              </thead>
              <tbody id="sales-leaderboard-body"></tbody>
            </table>
          </div>
        </div>

        <!-- Niche Leaderboard -->
        <div class="section-title">📊 Niche Leaderboard</div>
        <div class="card">
          <div class="leaderboard-table-wrap">
            <table class="leaderboard-table" id="niche-leaderboard-table">
              <thead>
                <tr>
                  <th style="cursor:default;"></th>
                  <th data-sort="name">Niche <span class="sort-arrow">▲▼</span></th>
                  <th data-sort="total">Total Proposals <span class="sort-arrow">▲▼</span></th>
                  <th data-sort="viewed">Viewed Proposals <span class="sort-arrow">▲▼</span></th>
                  <th data-sort="interviewed">Interviewed <span class="sort-arrow">▲▼</span></th>
                  <th data-sort="closed">Closed <span class="sort-arrow">▲▼</span></th>
                </tr>
              </thead>
              <tbody id="niche-leaderboard-body"></tbody>
            </table>
          </div>
        </div>

      </div>
      <?php include 'includes/footer.php'; ?>
    </div>
  </div>
</body>
<script>
  const navPageTitle = document.getElementById('page-title');
  if (navPageTitle) navPageTitle.textContent = 'Dashboard';
  const navPageBread = document.getElementById('page-bread');
  if (navPageBread) navPageBread.textContent = 'Home / Dashboard';

  // ------------------------------------------------------------------
  // Data
  // ------------------------------------------------------------------
  let profiles = JSON.parse(localStorage.getItem('upwork_profiles') || '[]');
  let bidders = JSON.parse(localStorage.getItem('upwork_bidders') || '[]');

  // ------------------------------------------------------------------
  // Role (simple login simulation, stored in localStorage)
  // ------------------------------------------------------------------
  const roleSelect = document.getElementById('role-select');
  const salesPersonField = document.getElementById('sales-person-field');
  const salesPersonSelect = document.getElementById('sales-person-select');

  function initRoleControls() {
    salesPersonSelect.innerHTML = bidders.map(b => `<option value="${b.id}">${b.name}</option>`).join('');

    const savedRole = localStorage.getItem('dash_role') || 'admin';
    const savedBidderId = localStorage.getItem('dash_bidder_id') || (bidders[0] ? bidders[0].id : '');

    roleSelect.value = savedRole;
    if (savedBidderId) salesPersonSelect.value = savedBidderId;
    salesPersonField.style.display = savedRole === 'sales' ? 'flex' : 'none';
  }

  roleSelect.addEventListener('change', function() {
    localStorage.setItem('dash_role', this.value);
    salesPersonField.style.display = this.value === 'sales' ? 'flex' : 'none';
    if (this.value === 'sales' && !localStorage.getItem('dash_bidder_id') && bidders[0]) {
      localStorage.setItem('dash_bidder_id', bidders[0].id);
      salesPersonSelect.value = bidders[0].id;
    }
    renderDashboard();
  });

  salesPersonSelect.addEventListener('change', function() {
    localStorage.setItem('dash_bidder_id', this.value);
    renderDashboard();
  });

  function getCurrentRole() {
    return localStorage.getItem('dash_role') || 'admin';
  }

  function getCurrentBidderId() {
    return localStorage.getItem('dash_bidder_id') || '';
  }

  // ------------------------------------------------------------------
  // Date filter
  // ------------------------------------------------------------------
  let filterFrom = '';
  let filterTo = '';

  function applyFilters() {
    filterFrom = document.getElementById('filter-date-from').value;
    filterTo = document.getElementById('filter-date-to').value;
    updateFilterNote();
    renderDashboard();
  }

  function resetFilters() {
    document.getElementById('filter-date-from').value = '';
    document.getElementById('filter-date-to').value = '';
    filterFrom = '';
    filterTo = '';
    updateFilterNote();
    renderDashboard();
  }

  function updateFilterNote() {
    const note = document.getElementById('filter-active-note');
    if (filterFrom || filterTo) {
      note.style.display = 'block';
      note.textContent = `📅 Showing data from ${filterFrom || 'the beginning'} to ${filterTo || 'today'}`;
    } else {
      note.style.display = 'none';
    }
  }

  // Auto-apply as soon as either date is changed — no need to click "Apply Filter"
  document.getElementById('filter-date-from').addEventListener('change', applyFilters);
  document.getElementById('filter-date-to').addEventListener('change', applyFilters);

  function isWithinDateRange(dateStr) {
    if (!dateStr) return false;
    if (filterFrom && dateStr < filterFrom) return false;
    if (filterTo && dateStr > filterTo) return false;
    return true;
  }

  function getFilteredProposals(profile) {
    const list = profile.proposals || [];
    if (!filterFrom && !filterTo) return list;
    return list.filter(pr => isWithinDateRange(pr.date));
  }

  // ------------------------------------------------------------------
  // Helpers
  // ------------------------------------------------------------------
  function countByStatus(proposalsList, status) {
    return proposalsList.filter(pr => pr.status === status).length;
  }

  function getBidderName(id) {
    const b = bidders.find(x => x.id === id);
    return b ? b.name : 'Unassigned';
  }

  // ------------------------------------------------------------------
  // Profile count cards
  // ------------------------------------------------------------------
  function renderProfileStats() {
    const grid = document.getElementById('profile-stats-grid');
    const role = getCurrentRole();
    const currentBidderId = getCurrentBidderId();

    let scopedProfiles = profiles;
    if (role === 'sales') {
      scopedProfiles = profiles.filter(p => p.bidderId === currentBidderId);
    }

    if (scopedProfiles.length === 0) {
      grid.innerHTML = '<div class="empty-msg">No profiles to show.</div>';
      return;
    }

    grid.innerHTML = scopedProfiles.map(p => {
      const filteredProposals = getFilteredProposals(p);
      const total = filteredProposals.length;
      const viewed = countByStatus(filteredProposals, 'viewed');
      const interviewed = countByStatus(filteredProposals, 'interviewed');
      const closed = countByStatus(filteredProposals, 'closed');
      const statusBadgeClass = p.status === 'active' ? 'badge-green' : p.status === 'paused' ? 'badge-gray' : 'badge-blue';
      return `
        <div class="profile-card">
          <div class="profile-card-top">
            <div class="profile-avatar">${p.name.charAt(0).toUpperCase()}</div>
            <div class="profile-card-name-wrap">
              <div class="profile-name">${p.name}</div>
              <div class="profile-card-niche">${p.niche || '—'}</div>
            </div>
            <span class="badge ${statusBadgeClass}">${p.status || '—'}</span>
          </div>
          <div class="profile-meta-grid">
            <div class="profile-meta-item">Total Proposals<strong class="green">${total}</strong></div>
            <div class="profile-meta-item">Viewed<strong class="yellow">${viewed}</strong></div>
            <div class="profile-meta-item">Interviewed<strong class="purple">${interviewed}</strong></div>
            <div class="profile-meta-item">Closed<strong class="green">${closed}</strong></div>
          </div>
          <div class="profile-card-bidder">Assigned to <strong>${getBidderName(p.bidderId)}</strong></div>
        </div>
      `;
    }).join('');
  }

  // ------------------------------------------------------------------
  // Sales Person Leaderboard
  // ------------------------------------------------------------------
  let salesSortKey = 'total';
  let salesSortDir = 'desc';

  function buildSalesLeaderboardRows() {
    return bidders.map(b => {
      const assignedProfiles = profiles.filter(p => p.bidderId === b.id);
      let allProposals = [];
      assignedProfiles.forEach(p => {
        allProposals = allProposals.concat(getFilteredProposals(p));
      });
      return {
        id: b.id,
        name: b.name,
        total: allProposals.length,
        viewed: countByStatus(allProposals, 'viewed'),
        interviewed: countByStatus(allProposals, 'interviewed'),
        closed: countByStatus(allProposals, 'closed')
      };
    });
  }

  function renderSalesLeaderboard() {
    let rows = buildSalesLeaderboardRows();
    rows = sortRows(rows, salesSortKey, salesSortDir);
    const tbody = document.getElementById('sales-leaderboard-body');

    if (rows.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--text3);padding:20px;">No sales persons added yet.</td></tr>';
    } else {
      tbody.innerHTML = rows.map((r, idx) => `
        <tr>
          <td class="rank-cell ${idx === 0 ? 'top1' : idx === 1 ? 'top2' : idx === 2 ? 'top3' : ''}">#${idx + 1}</td>
          <td>
            <div class="name-cell">
              <div class="mini-avatar">${r.name.charAt(0).toUpperCase()}</div>
              ${r.name}
            </div>
          </td>
          <td>${r.total}</td>
          <td>${r.viewed}</td>
          <td>${r.interviewed}</td>
          <td>${r.closed}</td>
        </tr>
      `).join('');
    }

    updateSortIndicators('sales-leaderboard-table', salesSortKey, salesSortDir);
  }

  // ------------------------------------------------------------------
  // Niche Leaderboard
  // ------------------------------------------------------------------
  let nicheSortKey = 'total';
  let nicheSortDir = 'desc';

  function buildNicheLeaderboardRows() {
    const nicheMap = {};
    profiles.forEach(p => {
      const nicheName = p.niche && p.niche.trim() ? p.niche.trim() : 'Uncategorized';
      if (!nicheMap[nicheName]) nicheMap[nicheName] = [];
      nicheMap[nicheName] = nicheMap[nicheName].concat(getFilteredProposals(p));
    });
    return Object.keys(nicheMap).map(nicheName => {
      const allProposals = nicheMap[nicheName];
      return {
        name: nicheName,
        total: allProposals.length,
        viewed: countByStatus(allProposals, 'viewed'),
        interviewed: countByStatus(allProposals, 'interviewed'),
        closed: countByStatus(allProposals, 'closed')
      };
    });
  }

  function renderNicheLeaderboard() {
    let rows = buildNicheLeaderboardRows();
    rows = sortRows(rows, nicheSortKey, nicheSortDir);
    const tbody = document.getElementById('niche-leaderboard-body');

    if (rows.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--text3);padding:20px;">No niches to show.</td></tr>';
    } else {
      tbody.innerHTML = rows.map((r, idx) => `
        <tr>
          <td class="rank-cell ${idx === 0 ? 'top1' : idx === 1 ? 'top2' : idx === 2 ? 'top3' : ''}">#${idx + 1}</td>
          <td><strong>${r.name}</strong></td>
          <td>${r.total}</td>
          <td>${r.viewed}</td>
          <td>${r.interviewed}</td>
          <td>${r.closed}</td>
        </tr>
      `).join('');
    }

    updateSortIndicators('niche-leaderboard-table', nicheSortKey, nicheSortDir);
  }

  // ------------------------------------------------------------------
  // Shared sorting helpers
  // ------------------------------------------------------------------
  function sortRows(rows, key, dir) {
    const sorted = [...rows].sort((a, b) => {
      let valA = a[key];
      let valB = b[key];
      if (typeof valA === 'string') {
        valA = valA.toLowerCase();
        valB = valB.toLowerCase();
        return dir === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
      }
      return dir === 'asc' ? valA - valB : valB - valA;
    });
    return sorted;
  }

  function updateSortIndicators(tableId, sortKey, sortDir) {
    const table = document.getElementById(tableId);
    table.querySelectorAll('th[data-sort]').forEach(th => {
      th.classList.remove('sorted');
      const arrow = th.querySelector('.sort-arrow');
      if (th.dataset.sort === sortKey) {
        th.classList.add('sorted');
        arrow.textContent = sortDir === 'asc' ? '▲' : '▼';
      } else {
        arrow.textContent = '▲▼';
      }
    });
  }

  document.getElementById('sales-leaderboard-table').querySelectorAll('th[data-sort]').forEach(th => {
    th.addEventListener('click', function() {
      const key = this.dataset.sort;
      if (salesSortKey === key) {
        salesSortDir = salesSortDir === 'asc' ? 'desc' : 'asc';
      } else {
        salesSortKey = key;
        salesSortDir = 'desc';
      }
      renderSalesLeaderboard();
    });
  });

  document.getElementById('niche-leaderboard-table').querySelectorAll('th[data-sort]').forEach(th => {
    th.addEventListener('click', function() {
      const key = this.dataset.sort;
      if (nicheSortKey === key) {
        nicheSortDir = nicheSortDir === 'asc' ? 'desc' : 'asc';
      } else {
        nicheSortKey = key;
        nicheSortDir = 'desc';
      }
      renderNicheLeaderboard();
    });
  });

  // ------------------------------------------------------------------
  // Master render
  // ------------------------------------------------------------------
  function renderDashboard() {
    renderProfileStats();
    renderSalesLeaderboard();
    renderNicheLeaderboard();
  }

  initRoleControls();
  renderDashboard();
</script>

</html>