<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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

  .badge-yellow {
    background: #fef3c7;
    color: #d97706;
  }

  .badge-red {
    background: #fee2e2;
    color: #dc2626;
  }

  .grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 20px;
  }

  .grid-2 {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 20px;
    margin-bottom: 20px;
  }

  .grid-4 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
  }

  .balance-card {
    background: #0f172a;
    color: white;
    border: none;
    position: relative;
    overflow: hidden;
  }

  .balance-card .label {
    font-size: 13px;
    color: #94a3b8;
    margin-bottom: 4px;
  }

  .balance-card .amount {
    font-size: 28px;
    font-weight: 700;
  }

  .credit-card {
    background: linear-gradient(135deg, #10b981 0%, #047857 100%);
    border-radius: 12px;
    padding: 16px;
    margin-top: 16px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
  }

  .credit-card .card-name {
    font-weight: 600;
    font-size: 14px;
  }

  .credit-card .card-num {
    font-size: 12px;
    opacity: 0.8;
    letter-spacing: 1px;
  }

  .goals-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .gauge-svg {
    width: 100px;
    height: 100px;
    position: relative;
  }

  .gauge-svg svg {
    transform: rotate(-90deg);
  }

  .gauge-bg {
    fill: none;
    stroke: #e2e8f0;
    stroke-width: 10;
  }

  .gauge-progress {
    fill: none;
    stroke: #10b981;
    stroke-width: 10;
    stroke-linecap: round;
    stroke-dasharray: 251.2;
    stroke-dashoffset: 125.6;
    transition: stroke-dashoffset 1s ease;
  }

  .gauge-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
  }

  .gauge-text strong {
    display: block;
    font-size: 18px;
    font-weight: 700;
  }

  .gauge-text span {
    font-size: 11px;
    color: var(--text3);
  }

  .payment-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid var(--border);
  }

  .payment-item:last-child {
    border-bottom: none;
  }

  .payment-item .p-info {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .payment-item .p-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--accentbg);
    color: var(--accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
  }

  .payment-item .p-name {
    font-size: 14px;
    font-weight: 600;
  }

  .payment-item .p-date {
    font-size: 11px;
    color: var(--text3);
  }

  .payment-item .p-amount {
    font-size: 14px;
    font-weight: 700;
    color: #dc2626;
  }

  .trans-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
  }

  .trans-item:last-child {
    border-bottom: none;
  }

  .trans-item .t-info {
    display: flex;
    gap: 12px;
    align-items: center;
  }

  .trans-item .t-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
  }

  .trans-item .t-name {
    font-size: 14px;
    font-weight: 600;
  }

  .trans-item .t-desc {
    font-size: 12px;
    color: var(--text3);
  }

  @media (max-width: 1024px) {
    .grid-3 {
      grid-template-columns: 1fr;
    }

    .grid-2 {
      grid-template-columns: 1fr;
    }

    .grid-4 {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (max-width: 768px) {
    .grid-4 {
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
        <div style="display:flex; justify-content:flex-end; margin-bottom:16px; gap:10px;">
          <label style="font-size:13px; color:var(--text2); font-weight:600;">Filter:</label>
          <select id="dashboard-bidder-filter"
            style="padding:6px 12px; border-radius:8px; border:1px solid var(--border); background:var(--surface); color:var(--text); outline:none;">
            <option value="all">All Team</option>
          </select>
        </div>
        <div class="grid-3">
          <div class="card balance-card">
            <div class="label">Total Revenue (Closed Deals)</div>
            <div class="amount" id="total-revenue">$0</div>
            <div class="credit-card">
              <div>
                <div class="card-name">SalesPro Platinum</div>
                <div class="card-num">**** **** **** 2598</div>
              </div>
              <div
                style="background: #fbbf24; width: 24px; height: 24px; border-radius: 50%; border: 2px solid #fcd34d;">
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-title">Monthly Target <span
                style="font-weight:400; font-size:12px; color:#9ca3af;">$20,000</span></div>
            <div class="goals-wrap">
              <div class="gauge-svg">
                <svg viewBox="0 0 100 100">
                  <circle cx="50" cy="50" r="40" class="gauge-bg" />
                  <circle cx="50" cy="50" r="40" class="gauge-progress" />
                </svg>
                <div class="gauge-text"><strong id="current-revenue">$0</strong><span>of $20k achieved</span></div>
              </div>
              <div style="text-align:right; font-size:12px;">
                <div style="color:#10b981; font-weight:600; font-size:20px;">0%</div>
                <div style="color:var(--text3);">Target Achieved</div>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-title">Upcoming Payments</div>
            <div id="upcoming-list">
              <div style="color:var(--text3); font-size:13px; padding:20px 0; text-align:center;">No pending payments 🎉
              </div>
            </div>
          </div>
        </div>
        <div class="grid-2">
          <div class="card">
            <div class="card-title">Recent Proposals</div>
            <div id="recent-transactions">
              <div style="color:var(--text3); font-size:13px; padding:20px 0; text-align:center;">No recent proposals
                logged.</div>
            </div>
          </div>
          <div class="card">
            <div class="card-title">Weekly Comparison</div>
            <div style="height: 200px; width:100%;"><canvas id="weeklyChart"></canvas></div>
          </div>
        </div>
        <div class="grid-4">
          <div class="card" style="text-align:center;">
            <div style="font-size:24px; font-weight:700; color:#10b981;" id="total-proposals">0</div>
            <div style="font-size:12px; color:var(--text3); margin-top:4px;">Total Proposals</div>
          </div>
          <div class="card" style="text-align:center;">
            <div style="font-size:24px; font-weight:700; color:#3b82f6;" id="active-profiles">0</div>
            <div style="font-size:12px; color:var(--text3); margin-top:4px;">Active Profiles</div>
          </div>
          <div class="card" style="text-align:center;">
            <div style="font-size:24px; font-weight:700; color:#8b5cf6;" id="team-size">0</div>
            <div style="font-size:12px; color:var(--text3); margin-top:4px;">Sales Reps</div>
          </div>
          <div class="card" style="text-align:center;">
            <div style="font-size:24px; font-weight:700; color:#ef4444;" id="pending-payments">0</div>
            <div style="font-size:12px; color:var(--text3); margin-top:4px;">Pending Payments</div>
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

  function initDefaultData() {
    if (!localStorage.getItem('upwork_profiles')) {
      const defaultProfiles = [{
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
      }];
      localStorage.setItem('upwork_profiles', JSON.stringify(defaultProfiles));
    }
    if (!localStorage.getItem('upwork_bidders')) {
      const defaultBidders = [{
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
      localStorage.setItem('upwork_bidders', JSON.stringify(defaultBidders));
    }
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
  initDefaultData();
  let profiles = JSON.parse(localStorage.getItem('upwork_profiles') || '[]');
  let bidders = JSON.parse(localStorage.getItem('upwork_bidders') || '[]');
  let payments = JSON.parse(localStorage.getItem('upwork_profile_payments') || '[]');
  const todayStr = new Date().toISOString().slice(0, 10);
  const thisMonth = todayStr.slice(0, 7);

  function getBidderName(id) {
    const b = bidders.find(x => x.id === id);
    return b ? b.name : 'Unassigned';
  }

  function renderDashboard(filterId = 'all') {
    let filteredProfiles = filterId === 'all' ? profiles : profiles.filter(p => p.bidderId === filterId);
    let totalRevenue = 0;
    let recentProps = [];
    filteredProfiles.forEach(p => {
      if (p.proposals) {
        p.proposals.forEach(pr => {
          if (pr.status === 'closed' || pr.status === 'Closed (Won)') {
            if (pr.paymentType === 'fixed') totalRevenue += (pr.amount || 0);
            else if (pr.paymentType === 'hourly') totalRevenue += ((pr.amount || 0) * (pr.hours || 0));
          }
          recentProps.push({
            profile: p.name,
            date: pr.date || '2026-01-01',
            status: pr.status,
            type: pr.paymentType,
            amount: pr.amount
          });
        });
      }
    });
    recentProps.sort((a, b) => new Date(b.date) - new Date(a.date));
    const totalProps = filteredProfiles.reduce((sum, p) => sum + (p.proposals ? p.proposals.length : 0), 0);
    document.getElementById('total-revenue').textContent = '$' + totalRevenue.toLocaleString();
    document.getElementById('current-revenue').textContent = '$' + totalRevenue.toLocaleString();
    const target = 20000;
    const perc = Math.min((totalRevenue / target) * 100, 100);
    document.querySelector('.gauge-progress').style.strokeDashoffset = 251.2 - (251.2 * perc / 100);
    document.querySelector('.gauge-text span').textContent = `of $${target.toLocaleString()} achieved`;
    const pendingBidders = bidders.filter(b => {
      const assigned = profiles.filter(p => p.bidderId === b.id);
      const hasPayment = assigned.some(p => payments.find(pay => pay.profileId === p.id && pay.month ===
      thisMonth));
      return assigned.length > 0 && !hasPayment;
    });
    const upcomingList = document.getElementById('upcoming-list');
    if (pendingBidders.length === 0) {
      upcomingList.innerHTML =
        '<div style="color:var(--text3); font-size:13px; padding:20px 0; text-align:center;">No pending payments 🎉</div>';
    } else {
      upcomingList.innerHTML = pendingBidders.slice(0, 3).map(b => `
        <div class="payment-item">
          <div class="p-info">
            <div class="p-avatar">${b.name.charAt(0)}</div>
            <div><div class="p-name">${b.name}</div><div class="p-date">Due this month</div></div>
          </div>
          <div class="p-amount">$${b.salary || 0}</div>
        </div>
      `).join('');
    }
    const transContainer = document.getElementById('recent-transactions');
    if (recentProps.length === 0) {
      transContainer.innerHTML =
        '<div style="color:var(--text3); font-size:13px; padding:20px 0; text-align:center;">No recent proposals logged.</div>';
    } else {
      transContainer.innerHTML = recentProps.slice(0, 3).map(t => `
        <div class="trans-item">
          <div class="t-info">
            <div class="t-icon">📄</div>
            <div><div class="t-name">${t.profile}</div><div class="t-desc">${t.date} · ${t.status} ${t.type ? '· '+t.type : ''}</div></div>
          </div>
          <div><span class="badge badge-green">${t.status}</span></div>
        </div>
      `).join('');
    }
    document.getElementById('total-proposals').textContent = totalProps;
    document.getElementById('active-profiles').textContent = filteredProfiles.filter(p => p.status === 'active').length;
    document.getElementById('team-size').textContent = bidders.length;
    document.getElementById('pending-payments').textContent = pendingBidders.length;
    const weeks = [];
    const weekData = [];
    const today = new Date();
    for (let i = 4; i >= 0; i--) {
      let d = new Date(today);
      d.setDate(d.getDate() - (i * 7));
      let weekNum = d.toISOString().slice(0, 10);
      weeks.push(`W${i+1}`);
      let count = 0;
      filteredProfiles.forEach(p => {
        if (p.proposals) {
          p.proposals.forEach(pr => {
            if (pr.date && pr.date >= weekNum && pr.date < new Date(d.getTime() + 7 * 86400000).toISOString()
              .slice(0, 10)) count++;
          });
        }
      });
      weekData.push(count);
    }
    const ctx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: weeks,
        datasets: [{
          label: 'Proposals',
          data: weekData,
          backgroundColor: '#10b981',
          borderRadius: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1
            },
            grid: {
              color: '#e5e7eb'
            }
          },
          x: {
            grid: {
              display: false
            }
          }
        }
      }
    });
  }
  const sel = document.getElementById('dashboard-bidder-filter');
  sel.innerHTML = '<option value="all">📊 All Team</option>';
  bidders.forEach(b => {
    sel.innerHTML += `<option value="${b.id}">👤 ${b.name}</option>`;
  });
  sel.addEventListener('change', function() {
    renderDashboard(this.value);
  });
  renderDashboard('all');
</script>

</html>