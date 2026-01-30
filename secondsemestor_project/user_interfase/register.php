<?php 
include "nav.php";

// connection
$con = mysqli_connect("localhost","root","","eproject_db");

// default messages
$errorMsg = "";
$successMsg = "";

if(isset($_POST['btn_submit'])) {
    $name     = $_POST['user_name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $address  = $_POST['address'];
    $phone    = $_POST['phone'];

    // check duplicate email
    $checkEmail = "SELECT * FROM user_rejester_db WHERE email='$email'";
    $checkEmailResult = mysqli_query($con, $checkEmail);

    // check duplicate password
    $checkPass = "SELECT * FROM user_rejester_db WHERE password='$password'";
    $checkPassResult = mysqli_query($con, $checkPass);

    if(mysqli_num_rows($checkEmailResult) > 0){
        $errorMsg = "❌ This email is already registered. Please use another email.";
    } 
    elseif(mysqli_num_rows($checkPassResult) > 0){
        $errorMsg = "❌ This password is already taken. Please choose another password.";
    }
    else {
        $insert = "INSERT INTO user_rejester_db (user_name, email, password, address, phone) 
                   VALUES ('$name', '$email', '$password', '$address', '$phone')";
        $result = mysqli_query($con, $insert);

        if($result){
            $successMsg = "✅ Registration Successful!";
            echo "<script>
                setTimeout(function(){
                    window.location.href = window.location.href;
                }, 2000);
            </script>";
        } else {
            $errorMsg = "❌ Insert failed: " . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Registration</title>
  <style>
    body {
      background: url('https://images.pexels.com/photos/814499/pexels-photo-814499.jpeg') center/cover no-repeat fixed;
      font-family: Arial, sans-serif;
    }
    .form-container {
      max-width: 500px;
      margin: 80px auto;
      padding: 35px;
      background: rgba(0,0,0,0.85);
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.4);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .form-container:hover {
      transform: scale(1.02);
      box-shadow: 0 6px 16px blue;
    }
    .form-container h2 {
      color: #fff;
      font-weight: bold;
      text-align: center;
      margin-bottom: 20px;
    }
    .form-control {
      width: 100%;
      height: 45px;
      padding: 8px;
      margin-bottom: 5px;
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
    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background: green;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
    }
    .btn:hover {
      background: darkgreen;
      transform: translateY(-2px);
    }
    .error-msg {
      font-size: 14px;
      margin-bottom: 10px;
    }
    .error { color: red; }
    .success { color: lightgreen; }
    .msg-box {
      display: none;
      padding: 12px;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 15px;
      animation: fadeIn 0.5s ease;
    }
    .success-box { background: rgba(0, 128, 0, 0.9); color: white; }
    .error-box { background: rgba(200, 0, 0, 0.9); color: white; }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>User Registration</h2>

    <!-- ✅ Success/Error Box -->
    <div id="successBox" class="msg-box success-box" 
        style="display: <?php echo !empty($successMsg) ? 'block' : 'none'; ?>;">
        <?php echo $successMsg; ?>
    </div>
    <div id="errorBox" class="msg-box error-box" 
        style="display: <?php echo !empty($errorMsg) ? 'block' : 'none'; ?>;">
        <?php echo $errorMsg; ?>
    </div>

    <form id="registerForm" method="POST" action="">
      <!-- <input type="text" id="name" class="form-control" placeholder="Full Name" name="user_name">
      <div id="nameError" class="error-msg"></div>

      <input type="text" id="email" class="form-control" placeholder="Email" name="email">
      <div id="emailError" class="error-msg"></div>

      <div style="position: relative;">
        <input type="password" id="password" class="form-control" placeholder="Password" name="password">
        <span id="togglePassword" 
          style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; color:#666; font-size:18px;">
          👁
        </span>
      </div>
      <div id="passError" class="error-msg"></div>

      <input type="text" id="address" class="form-control" placeholder="Address" name="address">
      <div id="addressError" class="error-msg"></div>

      <input type="text" id="phone" class="form-control" placeholder="Phone Number" name="phone">
      <div id="phoneError" class="error-msg"></div>-->

      
     
    <input type="text" id="name" class="form-control" placeholder="Full Name" 
       name="user_name" value="<?php echo isset($_POST['user_name']) ? $_POST['user_name'] : ''; ?>">

<input type="text" id="email" class="form-control" placeholder="Email" 
       name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">

<div style="position: relative;">
  <input type="password" id="password" class="form-control" placeholder="Password" 
         name="password" value="<?php echo isset($_POST['password']) ? $_POST['password'] : ''; ?>">
  <span id="togglePassword" 
    style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; color:#666; font-size:18px;">
    👁
  </span>
</div>

<input type="text" id="address" class="form-control" placeholder="Address" 
       name="address" value="<?php echo isset($_POST['address']) ? $_POST['address'] : ''; ?>">

<input type="text" id="phone" class="form-control" placeholder="Phone Number" 
       name="phone" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">
       <button type="submit" class="btn" name="btn_submit">Register</button>
</form>
  </div>

<script>
  // Hide success/error after 3 sec
  setTimeout(() => {
    let sBox = document.getElementById("successBox");
    let eBox = document.getElementById("errorBox");
    if(sBox) sBox.style.display = "none";
    if(eBox) eBox.style.display = "none";
  }, 3000);

  function validateName() {
    let name = document.getElementById("name").value.trim();
    let error = document.getElementById("nameError");
    if (name === "" || !isNaN(name)) {
      error.textContent = "❌ Enter a valid name";
      error.className = "error-msg error";
      return false;
    } else {
      error.textContent = "✅ Name looks good";
      error.className = "error-msg success";
      return true;
    }
  }

  function validateEmail() {
    let email = document.getElementById("email").value.trim();
    let error = document.getElementById("emailError");
    let pattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!pattern.test(email)) {
      error.textContent = "❌ Enter a valid email";
      error.className = "error-msg error";
      return false;
    } else {
      error.textContent = "✅ Email looks good";
      error.className = "error-msg success";
      return true;
    }
  }

  function validatePass() {
    let pass = document.getElementById("password").value.trim();
    let error = document.getElementById("passError");
    if (pass.length < 4) {
      error.textContent = "❌ Password must be at least 4 characters";
      error.className = "error-msg error";
      return false;
    } else {
      error.textContent = "✅ Password looks good";
      error.className = "error-msg success";
      return true;
    }
  }

  function validateAddress() {
    let address = document.getElementById("address").value.trim();
    let error = document.getElementById("addressError");
    if (address === "" || !isNaN(address)) {
      error.textContent = "❌ Enter a valid address";
      error.className = "error-msg error";
      return false;
    } else {
      error.textContent = "✅ Address looks good";
      error.className = "error-msg success";
      return true;
    }
  }

  function validatePhone() {
    let phone = document.getElementById("phone").value.trim();
    let error = document.getElementById("phoneError");
    if (phone === "" || isNaN(phone)) {
      error.textContent = "❌ Enter a valid phone number";
      error.className = "error-msg error";
      return false;
    } else {
      error.textContent = "✅ Phone number looks good";
      error.className = "error-msg success";
      return true;
    }
  }

  // live validation
  document.getElementById("name").oninput = validateName;
  document.getElementById("email").oninput = validateEmail;
  document.getElementById("password").oninput = validatePass;
  document.getElementById("address").oninput = validateAddress;
  document.getElementById("phone").oninput = validatePhone;

  // Form submit
  document.getElementById("registerForm").onsubmit = function() {
    if (validateName() & validateEmail() & validatePass() & validateAddress() & validatePhone()) {
      return true;
    } else {
      return false;
    }
  }

  // 👁 Password show/hide toggle
  const togglePassword = document.getElementById("togglePassword");
  const passwordField = document.getElementById("password");

  togglePassword.addEventListener("click", function () {
    if (passwordField.type === "password") {
      passwordField.type = "text";
      togglePassword.textContent = "🙈";
    } else {
      passwordField.type = "password";
      togglePassword.textContent = "👁";
    }
  });
</script>
</body>
</html>
