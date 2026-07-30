<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
</head>
<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  .header {
    background: #ffffff;
    height: 70px;
    padding: 0 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #e5e7eb;
    font-family: 'Segoe UI', system-ui, sans-serif;
    position: sticky;
    top: 0;
    z-index: 50;
  }

  .header-left {
    display: flex;
    flex-direction: column;
  }

  .greeting {
    font-size: 18px;
    font-weight: 700;
    color: #1f2937;
  }

  .greeting span {
    color: #10b981;
  }

  .date-sub {
    font-size: 12px;
    color: #6b7280;
    margin-top: 2px;
  }

  .header-right {
    display: flex;
    align-items: center;
    gap: 20px;
  }

  .search-box {
    display: flex;
    align-items: center;
    background: #f3f4f6;
    padding: 8px 16px;
    border-radius: 30px;
    border: 1px solid #e5e7eb;
    transition: all 0.2s;
  }

  .search-box:focus-within {
    border-color: #10b981;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
  }

  .search-box input {
    border: none;
    background: transparent;
    outline: none;
    padding: 0 8px;
    font-size: 14px;
    color: #1f2937;
    width: 180px;
  }

  .search-box input::placeholder {
    color: #9ca3af;
  }

  .search-box svg {
    width: 18px;
    height: 18px;
    color: #9ca3af;
  }

  .icon-btn {
    background: #f3f4f6;
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #4b5563;
    transition: 0.2s;
    font-size: 18px;
  }

  .icon-btn:hover {
    background: #e5e7eb;
    color: #111827;
  }

  .btn-export {
    background: #10b981;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: 0.2s;
  }

  .btn-export:hover {
    background: #059669;
    transform: translateY(-1px);
  }
</style>

<body>
  <header class="header">
    <div class="header-left">
      <div class="greeting">Hello, <span>User</span></div>
      <div class="date-sub"><?php echo date('F j, Y'); ?> · <?php echo date('l'); ?></div>
    </div>
    <div class="header-right">
      <!-- Search -->
      <div class="search-box">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
        <input type="text" placeholder="Search here...">
      </div>
      <!-- Notifications -->
      <button class="icon-btn">🔔</button>
      <!-- Export Button -->
      <button class="btn-export" onclick="downloadExcel()">📥 Export</button>
    </div>
  </header>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  <script>
    function downloadExcel() {
      // Your existing Excel download logic goes here (same as before)
      alert('Excel exported!');
    }
  </script>
</body>

</html>