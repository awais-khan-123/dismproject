<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Courier Management System</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
   li .dropdown-item:hover{
    background-color: black;
    color: white;
   }





  </style>
</head>
<body>

<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand fw-bold" href="index.html">
      <i class="fas fa-truck-fast"></i> Courier System
    </a>

    <!-- Mobile Toggle Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <!-- User Pages -->
        <li class="nav-item">
          <a class="nav-link" href="home.php"><i class="fas fa-home"></i> Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="register.php"><i class="fas fa-user-plus"></i> Register</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="user_login.php"><i class="fas fa-sign-in-alt"></i> User Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="book_courier.php"><i class="fas fa-box"></i> Book Courier</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="track_courier.php"><i class="fas fa-search-location"></i> Track Courier</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="user_history.php"><i class="fas fa-history"></i> History</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php"><i class="fas fa-history"></i> about</a>
        </li>

        <!-- Agent Pages -->
        <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="agentMenu" role="button" data-bs-toggle="dropdown">
            <i class="fas fa-user-tie"></i> Agent
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="agent_login.html"><i class="fas fa-sign-in-alt"></i> Agent Login</a></li>
            <li><a class="dropdown-item" href="new_courier.html"><i class="fas fa-plus-circle"></i> New Courier</a></li>
            <li><a class="dropdown-item" href="update_status.html"><i class="fas fa-sync-alt"></i> Update Status</a></li>
            <li><a class="dropdown-item" href="agent_reports.html"><i class="fas fa-file-alt"></i> Reports</a></li>
          </ul>
        </li> -->

        <!-- Admin Pages -->
        <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="adminMenu" role="button" data-bs-toggle="dropdown">
            <i class="fas fa-user-shield"></i> Admin
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="admin_login.html"><i class="fas fa-sign-in-alt"></i> Admin Login</a></li>
            <li><a class="dropdown-item" href="admin_dashboard.html"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li><a class="dropdown-item" href="manage_users.html"><i class="fas fa-users"></i> Manage Users</a></li>
            <li><a class="dropdown-item" href="manage_agents.html"><i class="fas fa-user-tie"></i> Manage Agents</a></li>
            <li><a class="dropdown-item" href="manage_couriers.html"><i class="fas fa-boxes"></i> Manage Couriers</a></li>
            <li><a class="dropdown-item" href="admin_reports.html"><i class="fas fa-file-alt"></i> Reports</a></li>
          </ul>
        </li> -->
      </ul>
    </div>
  </div>
</nav>
<!-- Navbar End -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 



