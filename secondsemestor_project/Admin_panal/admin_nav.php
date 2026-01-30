<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modern Dark Navbar</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', 'Poppins', sans-serif;}

/* Navbar */
.navbar {
  width: 100%;
  background: rgba(17,24,39,0.95);
  padding: 15px 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 1000;
  backdrop-filter: blur(8px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
  border-bottom: 1px solid rgba(255,255,255,0.05);
}

/* Logo */
.navbar .logo {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 26px;
  font-weight: 700;
  cursor: pointer;
  background: linear-gradient(90deg, #f87171, #fbbf24, #34d399, #3b82f6, #8b5cf6);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  transition: transform 0.3s ease, filter 0.3s ease;
}

.navbar .logo i {
  color: #3b82f6;
  font-size: 28px;
  transition: transform 0.3s ease, color 0.3s ease;
}

/* Smooth hover for logo */
.navbar .logo:hover {
  transform: scale(1.05);
}

/* Navbar links */
.navbar ul {
  list-style: none;
  display: flex;
  gap: 25px;
}

.navbar ul li a {
  text-decoration: none;
  color: #fff;
  font-size: 16px;
  padding: 8px 12px;
  border-radius: 6px;
  display: flex;
  align-items: center;
  gap: 8px;
  position: relative;
  font-weight: 500;
  transition: all 0.3s ease;
}

/* Underline invisible by default */
.navbar ul li a::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  width: 0;
  height: 3px;
  border-radius: 2px;
  background: linear-gradient(90deg, #f87171, #fbbf24, #34d399, #3b82f6, #8b5cf6, #ec4899, #facc15, #22d3ee);
  transition: width 0.3s ease;
}

/* Show underline on hover */
.navbar ul li a:hover::after {
  width: 100%;
}

/* Hover effect for text */
.navbar ul li a:hover {
  color: #b9ebc3ff;
  transform: scale(1.05);
}

/* Toggle button */
.toggle-btn {
  display: none;
  font-size: 24px;
  color: #fff;
  cursor: pointer;
  transition: transform 0.3s ease;
}
.toggle-btn:hover {
  transform: rotate(90deg);
}

/* Responsive */
@media(max-width:768px){
  .navbar ul {
    display: none;
    flex-direction: column;
    background: rgba(17,24,39,0.95);
    position: absolute;
    top: 60px; right: 20px;
    width: 220px;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
  }
  .navbar ul.active {
    display: flex;
    animation: slideDown 0.3s ease;
  }
  .toggle-btn {
    display: block;
  }
}

@keyframes slideDown {
  from {opacity:0; transform: translateY(-10px);}
  to {opacity:1; transform: translateY(0);}
}
</style>
</head>
<body>
<nav class="navbar">
  <div class="logo"><i class="fas fa-shield-alt"></i>Admin Panel</div>
  <div class="toggle-btn"><i class="fas fa-bars"></i></div>
  <ul>
    <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
    <li><a href="manage_user.php"><i class="fas fa-users-cog"></i>Manage Users</a></li>
    <li><a href="agent.php"><i class="fas fa-user-tie"></i>Agents</a></li>
    <li><a href="#"><i class="fas fa-shipping-fast"></i>Couriers</a></li>
    <li><a href="reports.php"><i class="fas fa-chart-line"></i>Reports</a></li>
    <li><a href="setting.php"><i class="fas fa-cog"></i>Settings</a></li>
  </ul>
</nav>

<script>
const toggleBtn = document.querySelector(".toggle-btn");
const navLinks = document.querySelector(".navbar ul");

toggleBtn.addEventListener("click", () => {
  navLinks.classList.toggle("active");
});
</script>
</body>
</html>
