<?php $currentPage = basename($_SERVER['SCRIPT_NAME']); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sidebar</title>
</head>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  .sidebar {
    width: 220px;
    background: #111827;
    /* Dark background */
    color: #9ca3af;
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    z-index: 100;
    padding: 20px 16px;
    font-family: 'Segoe UI', system-ui, sans-serif;
  }

  .sidebar-logo {
    font-size: 20px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 40px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .sidebar-logo span {
    color: #10b981;
  }

  /* Teal accent */
  .sidebar-logo .sub {
    font-size: 11px;
    color: #6b7280;
    font-weight: 400;
    margin-left: 4px;
  }

  .nav {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .nav-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 16px;
    border-radius: 10px;
    color: #9ca3af;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
  }

  .nav-item:hover {
    background: #1f2937;
    color: #ffffff;
  }

  .nav-item.active {
    background: #10b981;
    /* Teal Background */
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
  }

  .nav-item .icon {
    font-size: 18px;
    width: 24px;
    text-align: center;
  }

  .sidebar-footer {
    margin-top: auto;
    border-top: 1px solid #1f2937;
    padding-top: 16px;
  }

  .sidebar-date strong {
    color: #d1d5db;
    display: block;
    font-size: 13px;
  }

  .sidebar-date span {
    font-size: 11px;
    color: #6b7280;
  }

  .btn-logout {
    width: 100%;
    padding: 10px;
    background: #1f2937;
    color: #9ca3af;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
    margin-top: 10px;
  }

  .btn-logout:hover {
    background: #374151;
    color: #fff;
  }
</style>

<body>
  <aside class="sidebar">
    <div class="sidebar-logo">
      <span>📊</span> Sales<span>Dashboard</span>
    </div>

    <div class="nav">
      <a href="dashboard.php" class="nav-item<?php echo $currentPage === 'dashboard.php' ? ' active' : ''; ?>">
        <span class="icon">📊</span> Dashboard
      </a>
      <a href="profile.php" class="nav-item<?php echo $currentPage === 'profile.php' ? ' active' : ''; ?>">
        <span class="icon">👤</span> Profiles
      </a>
      <a href="bidder.php" class="nav-item<?php echo $currentPage === 'bidder.php' ? ' active' : ''; ?>">
        <span class="icon">🧑‍💼</span> Sales Reps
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
      <!-- <button class="btn-logout">🚪 Logout</button> -->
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