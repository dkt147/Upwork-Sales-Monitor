<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Analytics</title>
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
              <div class="stat-value">6.8</div>
              <div class="stat-sub">Total: 47</div>
            </div>
            <div class="stat-card stat-blue">
              <div class="stat-label">Monthly Payroll</div>
              <div class="stat-value">$950</div>
              <div class="stat-sub">$1,050 paid all-time</div>
            </div>
            <div class="stat-card stat-red">
              <div class="stat-label">Unassigned Profiles</div>
              <div class="stat-value">1</div>
              <div class="stat-sub">3 assigned</div>
            </div>
          </div>

          <div class="section-row">
            <div class="card" style="flex:1">
              <div class="card-title">Proposals by Profile</div>
              <div class="chart-bars">
                <div class="chart-bar-wrap">
                  <div class="chart-bar-val">14</div>
                  <div class="chart-bar" style="height:68px"></div>
                  <div class="chart-bar-label">John</div>
                </div>
                <div class="chart-bar-wrap">
                  <div class="chart-bar-val">8</div>
                  <div class="chart-bar" style="height:40px"></div>
                  <div class="chart-bar-label">Sarah</div>
                </div>
                <div class="chart-bar-wrap">
                  <div class="chart-bar-val">5</div>
                  <div class="chart-bar" style="height:25px"></div>
                  <div class="chart-bar-label">Design</div>
                </div>
              </div>
            </div>
            <div class="card" style="flex:1">
              <div class="card-title">Bidder Workload</div>
              <div>
                <div class="analytics-row">
                  <div class="analytics-label">Aisha Khan</div>
                  <div class="analytics-bar-bg">
                    <div class="analytics-fill" style="width:100%"></div>
                  </div>
                  <div class="analytics-val">2</div>
                </div>
                <div class="analytics-row">
                  <div class="analytics-label">Rahul Sharma</div>
                  <div class="analytics-bar-bg">
                    <div class="analytics-fill" style="width:50%"></div>
                  </div>
                  <div class="analytics-val">1</div>
                </div>
                <div class="analytics-row">
                  <div class="analytics-label">Maria Jones</div>
                  <div class="analytics-bar-bg">
                    <div class="analytics-fill" style="width:50%"></div>
                  </div>
                  <div class="analytics-val">1</div>
                </div>
              </div>
            </div>
          </div>

          <div class="section-row">
            <div class="card" style="flex:1">
              <div class="card-title">Profile Status Breakdown</div>
              <div>
                <div style="margin-bottom:10px;">
                  <div style="display:flex;justify-content:space-between;margin-bottom:3px;">
                    <span><span class="badge badge-green">active</span></span><span class="text3"
                      style="font-size:11px;color:var(--text3)">2 (50%)</span>
                  </div>
                  <div class="progress-bar" style="height:5px">
                    <div class="progress-fill" style="width:50%"></div>
                  </div>
                </div>
                <div style="margin-bottom:10px;">
                  <div style="display:flex;justify-content:space-between;margin-bottom:3px;">
                    <span><span class="badge badge-yellow">optimizing</span></span><span class="text3"
                      style="font-size:11px;color:var(--text3)">1 (25%)</span>
                  </div>
                  <div class="progress-bar" style="height:5px">
                    <div class="progress-fill" style="width:25%"></div>
                  </div>
                </div>
                <div style="margin-bottom:10px;">
                  <div style="display:flex;justify-content:space-between;margin-bottom:3px;">
                    <span><span class="badge badge-gray">paused</span></span><span class="text3"
                      style="font-size:11px;color:var(--text3)">1 (25%)</span>
                  </div>
                  <div class="progress-bar" style="height:5px">
                    <div class="progress-fill" style="width:25%"></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card" style="flex:1">
              <div class="card-title">💡 Optimization Tips</div>
              <div>
                <div class="alert alert-blue" style="margin-bottom:8px;"><span style="font-size:15px">📈</span> 1
                  profile(s) have fewer than 10 proposals — consider increasing bid frequency.</div>
                <div class="alert alert-gray" style="margin-bottom:8px;"><span style="font-size:15px">⏸️</span> 1
                  profile(s) paused — review and reactivate if ready.</div>
                <div class="alert alert-green"><span style="font-size:15px">✅</span> Everything looks great! Keep up the
                  momentum.</div>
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
  document.getElementById('page-title').textContent = 'Analytics';
  document.getElementById('page-bread').textContent = 'AI Voice Agent / Analytics';
</script>

</html>