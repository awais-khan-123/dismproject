<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * {margin:0; padding:0; box-sizing:border-box; font-family:Arial, sans-serif;}

    body {display:flex; min-height:100vh; transition:0.3s; flex-direction:row;}

    /* Themes */
    body.dark { background:#1e1e2f; color:#fff; }
    body.dark .sidebar { background:#111827; }
    body.dark .card, body.dark .chart-box, body.dark table tbody tr { background:#27293d; }
    body.dark table thead { background:#2563eb; }

    body.light { background:#f4f4f9; color:#333; }
    body.light .sidebar { background:#fff; color:#000; box-shadow:2px 0 5px rgba(0,0,0,0.1);}
    body.light .card, body.light .chart-box, body.light table tbody tr { background:#fff; color:#000; }
    body.light table thead { background:#4b5563; color:#fff; }

    body.blue { background:#e0f2fe; color:#0f172a; }
    body.blue .sidebar { background:#1e3a8a; }
    body.blue .card, body.blue .chart-box, body.blue table tbody tr { background:#bfdbfe; color:#0f172a; }
    body.blue table thead { background:#1d4ed8; color:#fff; }

    body.green { background:#ecfdf5; color:#064e3b; }
    body.green .sidebar { background:#065f46; }
    body.green .card, body.green .chart-box, body.green table tbody tr { background:#a7f3d0; color:#064e3b; }
    body.green table thead { background:#047857; color:#fff; }

    /* Sidebar */
    .sidebar {
      width:250px; padding:20px; position:fixed; top:0; bottom:0; left:0;
      transition:0.3s; overflow-y:auto; z-index:1000;
    }
    .sidebar h2 {text-align:center; margin-bottom:30px; color:inherit;}

    .sidebar a {
      display:block; text-decoration:none; padding:12px; border-radius:6px;
      margin:8px 0; transition:all 0.3s ease;
    }
    body.dark .sidebar a {color:#fff;} body.dark .sidebar a:hover {background:#000;}
    body.light .sidebar a {color:#111827;} body.light .sidebar a:hover {background:#ddd;}
    body.blue .sidebar a {color:#fff;} body.blue .sidebar a:hover {background:#1d4ed8;}
    body.green .sidebar a {color:#fff;} body.green .sidebar a:hover {background:#047857;}

    /* Theme container */
    .theme-container {
      margin-top:20px;
      width:100%;
    }
    .theme-container label {
      display:block;
      margin-bottom:5px;
      font-size:14px;
    }
    .theme-selector {
      width:100%; 
      padding:8px; 
      border-radius:6px; 
      font-size:14px; 
      max-width:100%;
    }

    /* Main content */
    .main {
      margin-left:250px; 
      padding:20px; 
      flex:1; 
      transition:0.3s;
      width:100%;
    }
    .main h1 {margin-bottom:20px;}

    /* Cards */
    .cards {
      display:grid; 
      grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); 
      gap:20px;
    }
    .card {
      padding:20px; border-radius:12px; 
      box-shadow:0 0 10px rgba(0,0,0,0.2); 
      transition:transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card:hover {transform:translateY(-5px);}
    .card h3 {margin-bottom:10px;}
    .card p {font-size:22px; font-weight:bold; color:#4ade80;}

    /* Chart */
    .chart-box {
      margin:20px 0; padding:20px; border-radius:12px; min-height:320px;
    }
    .chart-box canvas {width:100% !important; height:300px !important;}

    /* Table */
    table {width:100%; border-collapse:collapse; margin-top:20px; overflow-x:auto;}
    table thead th {padding:12px; text-align:left;}
    table tbody td {padding:12px;}

    /* Responsive */
    .toggle-btn {
      display:none; position:fixed; top:15px; left:15px; z-index:1100;
      background:#2563eb; color:#fff; border:none; padding:10px 15px;
      border-radius:6px; cursor:pointer;
    }

    @media(max-width:768px){
      body {flex-direction:column;}
      .sidebar {position:relative; width:100%; height:auto; left:0;}
      .main {margin-left:0; padding:10px;} 
      .cards {gap:10px;}
    }

    @media(max-width:400px){
      .main {padding:8px;} 
      .theme-selector {font-size:12px; padding:6px;}
      table thead th, table tbody td {padding:8px;}
    }
  </style>
</head>
<body>
  <!-- Toggle Button -->
  <button class="toggle-btn"><i class="fas fa-bars"></i></button>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="manage_user.php"><i class="fas fa-users"></i> Manage Users</a>
    <a href="agent.php"><i class="fas fa-user-tie"></i> Manage Agents</a>
    <a href="manage_couriars.php"><i class="fas fa-box"></i> Manage Couriers</a>
    <a href="reports.php"><i class="fas fa-chart-line"></i> Reports</a>
    <a href="setting.php"><i class="fas fa-cog"></i> Settings</a>
    <a href="logout.php"><i class="fas fa-cog"></i>Logout</a>

    <!-- Theme Container -->
    <div class="theme-container">
      <label for="theme">🎨 Theme:</label>
      <select id="theme" class="theme-selector">
        <option value="dark">Dark</option>
        <option value="light">Light</option>
        <option value="blue">Blue</option>
        <option value="green">Green</option>
      </select>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main">
    <h1>Welcome Admin 👋</h1>

    <div class="cards">
      <div class="card"><h3>Total Users</h3><p>120</p></div>
      <div class="card"><h3>Total Agents</h3><p>15</p></div>
      <div class="card"><h3>Total Couriers</h3><p>320</p></div>
      <div class="card"><h3>Earnings</h3><p>$4,500</p></div>
    </div>

    <div class="chart-box"><canvas id="myChart"></canvas></div>

    <h2>Recent Activities</h2>
    <table>
      <thead>
        <tr><th>User</th><th>Action</th><th>Date</th></tr>
      </thead>
      <tbody>
        <tr><td>Ali Khan</td><td>Booked Courier</td><td>2025-09-04</td></tr>
        <tr><td>Ahmed Raza</td><td>Courier Delivered</td><td>2025-09-03</td></tr>
        <tr><td>Sara Ahmed</td><td>New User Registered</td><td>2025-09-02</td></tr>
      </tbody>
    </table>
  </div>

  <script>
    // Chart.js
    const ctx = document.getElementById('myChart');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Pending', 'In-Transit', 'Delivered', 'Cancelled'],
        datasets: [{
          label: 'Couriers',
          data: [12, 19, 25, 3],
          backgroundColor: ['#facc15','#3b82f6','#22c55e','#ef4444'],
          maxBarThickness: 60, // bar ki max width fix
          borderRadius: 6       // thoda rounded look
        }]
      },
      options: {
        responsive:true,
        maintainAspectRatio:false,
        plugins:{legend:{labels:{color:'#fff'}}},
        scales:{
          x:{ticks:{color:'#fff'}, grid:{display:false}},
          y:{ticks:{color:'#fff'}, beginAtZero:true, grid:{color:'rgba(255,255,255,0.1)'}}
        }
      }
    });

    // Theme Selector
    const themeSelect = document.getElementById('theme');
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.body.classList.add(savedTheme);
    themeSelect.value = savedTheme;

    themeSelect.addEventListener('change', () => {
      document.body.className = '';
      document.body.classList.add(themeSelect.value);
      localStorage.setItem('theme', themeSelect.value);
    });

    // Sidebar Toggle
    const toggleBtn = document.querySelector('.toggle-btn');
    const sidebar = document.querySelector('.sidebar');
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('active');
    });
  </script>
</body>
</html>
