<?php include "nav.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #0f172a;
      color: #e2e8f0;
    }
    /* --- Header --- */
    .about-header {
      text-align: center;
      padding: 60px 20px 80px;
      background: linear-gradient(to right, #0ea5e9, #6366f1);
      color: white;
      position: relative;
    }
    .about-header h1 {
      font-size: 3rem;
      margin: 0;
      animation: fadeInDown 1s ease-in-out;
    }
    .about-header p {
      margin-top: 15px;
      font-size: 1.2rem;
      animation: fadeInUp 1s ease-in-out;
    }
    /* --- Auth buttons --- */
    .auth-links {
      position: absolute;
      top: 20px;
      right: 20px;
      display: flex;
      gap: 15px;
    }
    .auth-links a {
      text-decoration: none;
      padding: 10px 18px;
      border-radius: 8px;
      font-weight: bold;
      transition: 0.3s;
    }
    .auth-links .register {
      background: #facc15;
      color: #0f172a;
    }
    .auth-links .register:hover {
      background: #fbbf24;
    }
    .auth-links .login {
      background: transparent;
      border: 2px solid white;
      color: white;
    }
    .auth-links .login:hover {
      background: white;
      color: #0f172a;
    }

    @keyframes fadeInDown {
      from {opacity:0; transform: translateY(-30px);}
      to {opacity:1; transform: translateY(0);}
    }
    @keyframes fadeInUp {
      from {opacity:0; transform: translateY(30px);}
      to {opacity:1; transform: translateY(0);}
    }

    /* --- Section --- */
    .about-section {
      max-width: 1200px;
      margin: 50px auto;
      padding: 20px;
      text-align: center;
    }
    .about-section h2 {
      font-size: 2rem;
      margin-bottom: 20px;
      color: #38bdf8;
    }
    .about-section p {
      font-size: 1.1rem;
      line-height: 1.6;
      margin-bottom: 40px;
    }

    /* --- Feature Cards --- */
    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
    }
    .card {
      background: #1e293b;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.5);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
      cursor: pointer;
    }
    .card:hover {
      transform: translateY(-12px) scale(1.03);
      box-shadow: 0 10px 30px rgba(14,165,233,0.5);
      cursor:copy
    }
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .card-content {
      padding: 20px;
    }
    .card-content h3 {
      margin: 0 0 10px;
      font-size: 1.4rem;
      color: #facc15;
    }
    .card-content p {
      font-size: 1rem;
      color: #cbd5e1;
      line-height: 1.4;
    }

    /* --- Team --- */
    .team-section {
      margin-top: 70px;
    }
    .team-section h2 {
      color: #38bdf8;
      margin-bottom: 20px;
    }
    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }
    .team-card {
      background: #1e293b;
      border-radius: 16px;
      padding: 20px;
      text-align: center;
      transition: transform .3s;
    }
    .team-card:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 25px rgba(99,102,241,0.5);
    }
    .team-card img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 15px;
      border: 3px solid #38bdf8;
    }
    .team-card h4 {
      margin: 0;
      color: #facc15;
    }
    .team-card p {
      font-size: 0.9rem;
      color: #cbd5e1;
    }

    footer {
      margin-top: 60px;
      background: #0f172a;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      color: #94a3b8;
      border-top: 1px solid #1e293b;
    }
  </style>
</head>
<body>

  <div class="about-header">
    <div class="auth-links">
      <a href="register.php" class="register">Register</a>
      <a href="user_login.php" class="login">Login</a>
    </div>
    <h1>About Our Courier Service</h1>
    <p>Fast. Reliable. Modern Solutions for Your Deliveries.</p>
  </div>

  <div class="about-section">
    <h2>Who We Are</h2>
    <p>
      We are a next-generation courier and logistics company, 
      committed to providing reliable delivery services across the nation. 
      Our mission is to bring speed, trust, and technology together to serve you better.
    </p>

    <div class="card-grid">
      <div class="card">
        <img src="../img/about1.avif" alt="Delivery">
        <div class="card-content">
          <h3>Nationwide Coverage</h3>
          <p>We deliver to every city and town, ensuring your parcels reach safely and on time.</p>
        </div>
      </div>
      <div class="card">
        <img src="../img/about2.webp" alt="Logistics">
        <div class="card-content">
          <h3>Smart Logistics</h3>
          <p>AI-powered route planning makes our services faster and cost-effective.</p>
        </div>
      </div>
      <div class="card">
        <img src="../img/about3.webp" alt="Courier">
        <div class="card-content">
          <h3>Secure Handling</h3>
          <p>Your packages are handled with care and monitored throughout the journey.</p>
        </div>
      </div>
    </div>

    <div class="team-section">
      <h2>Meet Our Team</h2>
      <div class="team-grid">
        <div class="team-card">
          <img src="../img/ceo.webp" alt="CEO">
          <h4>Ali Khan</h4>
          <p>Founder & CEO</p>
        </div>
        <div class="team-card">
          <img src="../img/manager.webp" alt="Manager">
          <h4>Sara Ahmed</h4>
          <p>Operations Manager</p>
        </div>
        <div class="team-card">
          <img src="../img/tech.webp" alt="Tech">
          <h4>Usman Malik</h4>
          <p>Lead Developer</p>
        </div>
        <div class="team-card">
          <img src="../img/suport.webp" alt="Support">
          <h4>Ayesha Noor</h4>
          <p>Customer Support</p>
        </div>
      </div>
    </div>
  </div>

  <footer>
    © 2025 Courier Express. All Rights Reserved.
  </footer>

</body>
</html>
