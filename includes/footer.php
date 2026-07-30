<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer</title>
</head>
<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  .app-footer {
    padding: 16px 32px;
    border-top: 1px solid #e5e7eb;
    background: #ffffff;
    font-family: 'Segoe UI', system-ui, sans-serif;
    font-size: 12px;
    color: #6b7280;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: auto;
  }

  .app-footer a {
    color: #6b7280;
    text-decoration: none;
  }

  .app-footer a:hover {
    color: #10b981;
  }
</style>

<body>
  <footer class="app-footer">
    <div>© <?php echo date('Y'); ?> SalesPro Manager.</div>
    <div>Built with ❤️ for your team</div>
  </footer>
</body>

</html>