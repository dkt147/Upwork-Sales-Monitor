<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer</title>
</head>
<style>
  :root {
    --text-muted: #5a6080;
    --border: #2e3250;
    --text2: #8890b0;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  .app-footer {
    padding: 14px 24px;
    border-top: 1px solid var(--border);
    font-family: 'Segoe UI', system-ui, sans-serif;
    font-size: 12px;
    color: var(--text2);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    background: #1a1d27;
  }
  .app-footer a { color: var(--text2); text-decoration: none; }
  .app-footer a:hover { color: #fff; }
</style>
<body>
  <footer class="app-footer">
    <div>© 2026 Upwork Manager. All rights reserved.</div>
    <div>Upwork Manager v1.0&nbsp;|&nbsp;Freelancer Management System</div>
  </footer>
</body>
</html>