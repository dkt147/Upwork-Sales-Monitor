<?php $currentPage = basename($_SERVER['SCRIPT_NAME']); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sidebar</title>
</head>
<style>
  :root {
    --bg: #0f1117;
    --surface: #1a1d27;
    --surface2: #22263a;
    --border: #2e3250;
    --accent: #14a800;
    --text: #e8eaf0;
    --text2: #8890b0;
    --text3: #5a6080;
    --sidebar-width: 210px;
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  .sidebar {
    width: var(--sidebar-width);
    background: var(--surface);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    z-index: 100;
    overflow-y: auto;
    font-family: 'Segoe UI', system-ui, sans-serif;
  }

  .sidebar-logo {
    padding: 16px 16px 14px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .sidebar-logo .brand {
    font-size: 15px;
    font-weight: 700;
    color: var(--text);
  }

  .sidebar-logo .brand span {
    color: var(--accent);
  }

  .sidebar-logo .sub {
    font-size: 10px;
    color: var(--text3);
    margin-top: 1px;
  }

  .sidebar-logo .badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: rgba(20, 168, 0, 0.15);
    color: var(--accent);
    font-size: 10px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 20px;
    margin-left: 6px;
  }

  .nav {
    padding: 12px 10px;
    flex: 1;
  }

  .nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 8px;
    cursor: pointer;
    margin-bottom: 2px;
    color: var(--text2);
    font-size: 13px;
    font-weight: 500;
    transition: all 0.15s;
    text-decoration: none;
    user-select: none;
  }

  .nav-item:hover {
    background: var(--surface2);
    color: var(--text);
  }

  .nav-item.active {
    background: rgba(20, 168, 0, 0.1);
    color: var(--accent);
  }

  .nav-item .icon {
    font-size: 15px;
    width: 20px;
    text-align: center;
  }

  .sidebar-footer {
    padding: 14px 16px;
    border-top: 1px solid var(--border);
  }

  .sidebar-date strong {
    color: var(--text2);
    display: block;
    font-size: 13px;
  }

  .sidebar-date span {
    font-size: 11px;
    color: var(--text3);
  }

  ::-webkit-scrollbar {
    width: 6px;
  }

  ::-webkit-scrollbar-track {
    background: transparent;
  }

  ::-webkit-scrollbar-thumb {
    background: #2e3250;
    border-radius: 3px;
  }
</style>

<body>
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div>
        <div class="brand">Up<span>work</span> Mgr <span class="badge">LIVE</span></div>
        <div class="sub">Freelancer Management</div>
      </div>
    </div>

    <div class="nav">
      <a href="dashboard.php" class="nav-item<?php echo $currentPage === 'dashboard.php' ? ' active' : ''; ?>">
        <span class="icon">📊</span> Dashboard
      </a>
      <a href="profile.php" class="nav-item<?php echo $currentPage === 'profile.php' ? ' active' : ''; ?>">
        <span class="icon">👤</span> Profiles
      </a>
      <a href="bidder.php" class="nav-item<?php echo $currentPage === 'bidder.php' ? ' active' : ''; ?>">
        <span class="icon">🧑‍💼</span> Bidders
      </a>
      <a href="payment.php" class="nav-item<?php echo $currentPage === 'payment.php' ? ' active' : ''; ?>">
        <span class="icon">💰</span> Payments
      </a>
      <a href="daily-planner.php" class="nav-item<?php echo $currentPage === 'daily-planner.php' ? ' active' : ''; ?>">
        <span class="icon">📝</span> Daily Planner
      </a>
      <a href="analytics.php" class="nav-item<?php echo $currentPage === 'analytics.php' ? ' active' : ''; ?>">
        <span class="icon">📈</span> Analytics
      </a>
    </div>

    <div class="sidebar-footer">
      <div class="sidebar-date">
        <strong id="today-date"></strong>
        <span id="today-day"></span>
      </div>
    </div>
  </aside>
</body>
<script>
  const today = new Date();
  document.getElementById('today-date').textContent = today.toLocaleDateString('en-US', {
    month: 'long',
    day: 'numeric',
    year: 'numeric'
  });
  document.getElementById('today-day').textContent = today.toLocaleDateString('en-US', {
    weekday: 'long'
  });
</script>

</html>