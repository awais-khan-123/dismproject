<?php include "nav.php";?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Login</title>
  <style>
    body {
      background: url('https://images.pexels.com/photos/268533/pexels-photo-268533.jpeg') center/cover no-repeat fixed;
      font-family: Arial, sans-serif;
    }

    .form-container {
      max-width: 450px;
      margin: 80px auto;
      padding: 35px;
      background: rgba(0,0,0,0.85);
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    }
    .form-container h2 {
      color: #fff;
      text-align: center;
      margin-bottom: 20px;
    }
    .form-control {
      width: 100%;
      height: 45px;
      padding: 8px 40px 8px 10px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 2px solid transparent;
      font-size: 15px;
      transition: all 0.3s ease;
    }
    .form-control:focus {
      border: 2px solid green;
      box-shadow: 0 0 8px rgba(0,255,0,0.5);
      outline: none;
    }
    .password-wrapper {
      position: relative;
    }
    .toggle-password {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 18px;
      color: #ccc;
    }
    .toggle-password:hover {
      color: white;
    }
    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background: green;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }
    .btn:hover {
      background: darkgreen;
    }
    .extra-buttons {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      margin-top: 12px;
      flex-wrap: wrap;
    }
    .extra-buttons .btn {
      flex: 1;
      background: #007BFF;
    }
    .extra-buttons .btn:hover {
      background: #0056b3;
    }
    .forgot-btn {
      background: #ff9800 !important;
    }
    .forgot-btn:hover {
      background: #e68900 !important;
    }
    .admin-btn {
      background: #b71c1c !important;
    }
    .admin-btn:hover {
      background: #7f0000 !important;
    }
    /* Success/Error Box */
    .message-box {
      display: none;
      padding: 12px;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 15px;
      font-weight: bold;
      animation: fadeIn 0.5s ease;
    }
    .success-box {
      background: rgba(0, 128, 0, 0.9);
      color: white;
    }
    .error-box {
      background: rgba(200, 0, 0, 0.9);
      color: white;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>User Login/Admin login</h2>
    <div id="messageBox" class="message-box"></div>

    <form id="loginForm">
      <input type="text" id="email" class="form-control" placeholder="Email">

      <!-- Password + Eye -->
      <div class="password-wrapper">
        <input type="password" id="password" class="form-control" placeholder="Password">
        <span class="toggle-password" onclick="togglePassword()">👁️</span>
      </div>

      <button type="submit" class="btn">Login</button>

      <!-- <div class="extra-buttons">
        <button type="button" class="btn" > <a href="user_signup.php">Sign Up</a>Sign Up</button>
        <button type="button" class="btn forgot-btn">Forgot Password</button>
        <button type="button" class="btn admin-btn">Admin Login</button>
      </div> -->
<div class="extra-buttons">
  <button type="button" class="btn" onclick="location.href='user_signup.php'">Sign Up</button>
  <button type="button" class="btn forgot-btn" onclick="location.href='forgot_password.php'">Forgot Password</button>

</div>

    </form>
  </div>
<script>
  // 👁️ Password show/hide
  function togglePassword() {
    let passwordField = document.getElementById("password");
    let eyeIcon = document.querySelector(".toggle-password");

    if (passwordField.type === "password") {
      passwordField.type = "text";
      eyeIcon.textContent = "🙈";
    } else {
      passwordField.type = "password";
      eyeIcon.textContent = "👁️";
    }
  }

  // 🟢 Login Check
  document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();
    let messageBox = document.getElementById("messageBox");

    // User dummy credentials
    let correctEmail = "test@gmail.com";
    let correctPass = "12345";

    // Admin credentials
    let adminEmail = "mawais256963@gmail.com";
    let adminPass = "awaiskhan@123";

    if (email === "" || password === "") {
      messageBox.style.display = "block";
      messageBox.className = "message-box error-box";
      messageBox.innerText = "❌ Please fill in all fields!";

      setTimeout(() => { messageBox.style.display = "none"; }, 3000);
    } 
    else if (email === adminEmail) {
      // 👉 Admin login
      if (password === adminPass) {
        messageBox.style.display = "block";
        messageBox.className = "message-box success-box";
        messageBox.innerText = "✅ Welcome Admin!";

        // ✅ Reset form
        document.getElementById("loginForm").reset();

        // ✅ 3 sec tak message show karne ke baad redirect
        setTimeout(() => {
          messageBox.style.display = "none";
          window.location.href = "../Admin_panal/admin_dashboard.php";
        }, 3000);
      } else {
        messageBox.style.display = "block";
        messageBox.className = "message-box error-box";
        messageBox.innerText = "❌ Admin not found!";
        
        setTimeout(() => { messageBox.style.display = "none"; }, 3000);
      }
    }
    else if (email === correctEmail && password === correctPass) {
      // 👉 User login success
      messageBox.style.display = "block";
      messageBox.className = "message-box success-box";
      messageBox.innerText = "✅ User Login Successful!";

      // ✅ Reset form
      document.getElementById("loginForm").reset();

      // ✅ 3 sec tak message show karne ke baad redirect
      setTimeout(() => {
        messageBox.style.display = "none";
        window.location.href = "home.php";
      }, 3000);
    } 
    else {
      // 👉 Any other email = User not found
      messageBox.style.display = "block";
      messageBox.className = "message-box error-box";
      messageBox.innerText = "❌ User not found!";

      setTimeout(() => { messageBox.style.display = "none"; }, 3000);
    }
  });
</script>




</body>
</html>
