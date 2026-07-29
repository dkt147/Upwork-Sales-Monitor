<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
</head>
<style>
  :root {
    --bg: #0f1117;
    --surface: #1a1d27;
    --border: #2e3250;
    --accent: #14a800;
    --text: #e8eaf0;
    --text2: #8890b0;
    --shadow: 0 2px 10px rgba(0,0,0,0.4);
    --header-height: 48px;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }

  .header {
    height: var(--header-height);
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    position: sticky;
    top: 0;
    z-index: 50;
    box-shadow: var(--shadow);
    font-family: 'Segoe UI', system-ui, sans-serif;
  }
  .header-left { display: flex; align-items: center; gap: 12px; }
  .header-title { font-size: 15px; font-weight: 700; color: var(--text); }
  .header-title span { color: var(--accent); }
  .header-filename { font-size: 12px; color: var(--text2); flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .header-filename.loaded { color: var(--accent); }
  .header-right { display: flex; align-items: center; gap: 10px; }
  .btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;
    cursor: pointer; border: none; transition: all 0.15s; white-space: nowrap;
  }
  .btn-ghost { background: #22263a; color: var(--text2); border: 1px solid var(--border); }
  .btn-ghost:hover { color: var(--text); border-color: #5a6080; }
  .btn-save { background: rgba(20,168,0,0.1); color: var(--accent); border: 1px solid var(--accent); }
  .btn-save:hover { background: var(--accent); color: #fff; }
</style>
<body>
  <header class="header">
    <div class="header-left">
      <div class="header-title">Up<span>work</span> Mgr</div>
      <div class="header-filename loaded" id="page-filename">📄 upwork-manager.xlsx</div>
    </div>
    <div class="header-right">
      <label class="btn btn-ghost" style="cursor:pointer">
        📂 Load File
        <input type="file" accept=".xlsx" style="display:none">
      </label>
      <!-- ✅ UPDATED: Save Button with onclick -->
      <button class="btn btn-save" id="save-excel-btn" onclick="downloadExcel()">💾 Save to Excel</button>
    </div>
  </header>

  <!-- ✅ Load XLSX Library and Download Logic -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  <script>
    function downloadExcel() {
      // 1. Profiles
      const profileRows = (typeof profiles !== 'undefined' ? profiles : []).map(p => ({
        id: p.id || '',
        name: p.name || '',
        niche: p.niche || '',
        bidderId: p.bidderId || '',
        proposals: p.proposals || 0,
        status: p.status || 'active',
        url: p.url || '',
        notes: p.notes || '',
        createdAt: p.createdAt || new Date().toISOString().slice(0,10),
        updatedAt: p.updatedAt || new Date().toISOString().slice(0,10)
      }));

      // 2. Bidders
      const bidderRows = (typeof bidders !== 'undefined' ? bidders : []).map(b => ({
        id: b.id || '',
        name: b.name || '',
        contact: b.contact || '',
        salary: b.salary || 0,
        payDay: b.payDay || 0,
        skill: b.skill || '',
        notes: b.notes || '',
        createdAt: b.createdAt || new Date().toISOString().slice(0,10)
      }));

      // 3. Payments
      const paymentRows = (typeof payments !== 'undefined' ? payments : []).map(p => ({
        id: p.id || '',
        bidderId: p.bidderId || '',
        amount: p.amount || 0,
        month: p.month || '',
        dueDate: p.dueDate || '',
        paidDate: p.paidDate || '',
        status: p.status || 'pending',
        notes: p.notes || '',
        createdAt: p.createdAt || new Date().toISOString().slice(0,10)
      }));

      // 4. Todos
      const todoRows = [];
      if (typeof state !== 'undefined' && state.todos) {
        Object.keys(state.todos).forEach(date => {
          state.todos[date].forEach(t => {
            todoRows.push({
              date: date,
              id: t.id || '',
              text: t.text || '',
              priority: t.priority || 'med',
              done: t.done ? 1 : 0,
              createdAt: t.createdAt || Date.now()
            });
          });
        });
      }

      // 5. Notes
      const noteRows = [];
      if (typeof state !== 'undefined' && state.notes) {
        Object.keys(state.notes).forEach(date => {
          if (state.notes[date]) {
            noteRows.push({
              date: date,
              text: state.notes[date]
            });
          }
        });
      }

      // Create Excel Workbook
      const wb = XLSX.utils.book_new();

      // Append Sheets (with exact columns)
      XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(profileRows.length ? profileRows : [{ id:'',name:'',niche:'',bidderId:'',proposals:'',status:'',url:'',notes:'',createdAt:'',updatedAt:'' }]), 'Profiles');
      XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(bidderRows.length ? bidderRows : [{ id:'',name:'',contact:'',salary:'',payDay:'',skill:'',notes:'',createdAt:'' }]), 'Bidders');
      XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(paymentRows.length ? paymentRows : [{ id:'',bidderId:'',amount:'',month:'',dueDate:'',paidDate:'',status:'',notes:'',createdAt:'' }]), 'Payments');
      XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(todoRows.length ? todoRows : [{ date:'',id:'',text:'',priority:'',done:'',createdAt:'' }]), 'Todos');
      XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(noteRows.length ? noteRows : [{ date:'', text:'' }]), 'Notes');

      // Trigger Download
      XLSX.writeFile(wb, 'upwork-manager.xlsx');
    }
  </script>
</body>
</html>