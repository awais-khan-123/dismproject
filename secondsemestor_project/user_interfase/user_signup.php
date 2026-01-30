<?php include "nav.php";?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Sign Up</title>
  <style>
    body {
      background: url('../img/signupbackground.avif') center/cover no-repeat fixed;
      font-family: Arial, sans-serif;
    }

    .form-container {
      max-width: 500px;
      margin: 60px auto;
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
      margin-bottom: 10px;
      border-radius: 6px;
      border: 2px solid transparent;
      font-size: 15px;
      transition: all 0.3s ease;
    }
    .form-control:focus {
      border: 2px solid #4CAF50;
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
    .strength-text {
      font-size: 14px;
      margin-bottom: 10px;
      font-weight: bold;
    }
    .strength-weak { color: red; }
    .strength-medium { color: orange; }
    .strength-strong { color: lightgreen; }

    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background:green;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }
    .btn:hover {
      background:darkgreen;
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
    <h2>Create Your Account</h2>
    <div id="messageBox" class="message-box"></div>

    <form id="signupForm">
      <input type="text" id="fullname" class="form-control" placeholder="Full Name">
      <input type="email" id="email" class="form-control" placeholder="Email">
      <input type="text" id="phone" class="form-control" placeholder="Phone Number">
      <input type="text" id="address" class="form-control" placeholder="Address">

      <!-- Password field -->
      <div class="password-wrapper">
        <input type="password" id="password" class="form-control" placeholder="Password">
        <span class="toggle-password" onclick="togglePassword('password', this)">👁️</span>
      </div>
      <div id="strengthMessage" class="strength-text"></div>

      <!-- Confirm Password field -->
      <div class="password-wrapper">
        <input type="password" id="confirmPassword" class="form-control" placeholder="Confirm Password">
        <span class="toggle-password" onclick="togglePassword('confirmPassword', this)">👁️</span>
      </div>

      <button type="submit" class="btn">Sign Up</button>
    </form>
  </div>

  <script>
    // 👁️ Password show/hide function
    function togglePassword(fieldId, icon) {
      let passwordField = document.getElementById(fieldId);

      if (passwordField.type === "password") {
        passwordField.type = "text";
        icon.textContent = "🙈";
      } else {
        passwordField.type = "password";
        icon.textContent = "👁️";
      }
    }

    // 🔑 Password Strength Checker
    document.getElementById("password").addEventListener("input", function() {
      let password = this.value;
      let strengthMessage = document.getElementById("strengthMessage");

      let strength = 0;
      if (password.length >= 6) strength++;
      if (/[A-Z]/.test(password)) strength++;
      if (/[0-9]/.test(password)) strength++;
      if (/[@$!%*?&]/.test(password)) strength++;

      if (strength === 0) {
        strengthMessage.textContent = "";
      } else if (strength <= 1) {
        strengthMessage.textContent = "Weak Password ❌";
        strengthMessage.className = "strength-text strength-weak";
      } else if (strength === 2 || strength === 3) {
        strengthMessage.textContent = "Medium Password ⚠️";
        strengthMessage.className = "strength-text strength-medium";
      } else if (strength >= 4) {
        strengthMessage.textContent = "Strong Password ✅";
        strengthMessage.className = "strength-text strength-strong";
      }
    });

    // ✅ Form Validation
    document.getElementById("signupForm").addEventListener("submit", function(e) {
      e.preventDefault();

      let fullname = document.getElementById("fullname").value.trim();
      let email = document.getElementById("email").value.trim();
      let phone = document.getElementById("phone").value.trim();
      let address = document.getElementById("address").value.trim();
      let password = document.getElementById("password").value.trim();
      let confirmPassword = document.getElementById("confirmPassword").value.trim();
      let messageBox = document.getElementById("messageBox");

      if(fullname === "" || email === "" || phone === "" || address === "" || password === "" || confirmPassword === "") {
        messageBox.style.display = "block";
        messageBox.className = "message-box error-box";
        messageBox.innerText = "❌ Please fill in all fields!";
      } 
      else if(password.length < 6) {
        messageBox.style.display = "block";
        messageBox.className = "message-box error-box";
        messageBox.innerText = "❌ Password must be at least 6 characters!";
      } 
      else if(password !== confirmPassword) {
        messageBox.style.display = "block";
        messageBox.className = "message-box error-box";
        messageBox.innerText = "❌ Passwords do not match!";
      }
      else {
        messageBox.style.display = "block";
        messageBox.className = "message-box success-box";
        messageBox.innerText = "✅ Account Created Successfully!";

        // ✅ Form reset after success
        document.getElementById("signupForm").reset();
        document.getElementById("strengthMessage").textContent = "";

        // ✅ Hide message after 3s
        setTimeout(() => {
          messageBox.style.display = "none";
        }, 3000);
      }
    });
  </script>
</body>
</html>
