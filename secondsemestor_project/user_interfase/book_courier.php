<?php
include "nav.php";

// DB Connection
$conn = mysqli_connect("localhost","root","","eproject_db");
if(!$conn){
  die("❌ DB Connection Failed: ".mysqli_connect_error());
}

$message = "";
$trackingId = ""; // empty initially, generate only on insert

// ---------- INSERT QUERY ----------
if($_SERVER['REQUEST_METHOD']=="POST"){
    $senderName   = $_POST['senderName'];
    $receiverName = $_POST['receiverName'];
    $phone        = $_POST['phone'];
    $email        = $_POST['email'];
    $password     = $_POST['password'];
    $fromDistrict = $_POST['fromDistrict'];
    $toDistrict   = $_POST['toDistrict'];
    $accountNumber= $_POST['accountNumber'];
    $paymentMethod= $_POST['paymentMethod'];
    $courierMethod= $_POST['courierMethod'];
    $weight       = $_POST['weight'];

    // Urgent checkbox handle
    $urgent = isset($_POST['urgent']) ? 1 : 0;

    // Price clean (Rs remove)
    $price = $_POST['price'];
    $price = preg_replace('/[^0-9.]/', '', $price);

    // Validation check
    if(empty($senderName) || empty($receiverName) || empty($phone) || empty($email) || empty($password) ||
       empty($fromDistrict) || empty($toDistrict) || empty($accountNumber) || empty($paymentMethod) || 
       empty($courierMethod) || empty($weight)){
        $message = "<div id='msgBox' class='message-box error-box'>❌ Please fill in all fields!</div>";
    } else {
        // ✅ Generate UNIQUE trackingId
        do {
            $trackingId = "TRK-" . time() . "-" . rand(100,999);
            $check = mysqli_query($conn,"SELECT trackingId FROM couriers WHERE trackingId='$trackingId'");
        } while(mysqli_num_rows($check) > 0);

        // SQL Insert
        $sql = "INSERT INTO couriers 
        (trackingId, senderName, receiverName, phone, email, password, fromDistrict, toDistrict, accountNumber, paymentMethod, courierMethod, weight, urgent, price) 
        VALUES 
        ('$trackingId','$senderName','$receiverName','$phone','$email','$password','$fromDistrict','$toDistrict','$accountNumber','$paymentMethod','$courierMethod','$weight','$urgent','$price')";

        if(mysqli_query($conn,$sql)){
            $message = "<div id='msgBox' class='message-box success-box'>✅ Courier booked successfully! Tracking ID: $trackingId</div>";
        } else {
            $message = "<div id='msgBox' class='message-box error-box'>❌ Something went wrong. Please try again later.</div>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Courier</title>
  <style>
    body {
      background: url('https://images.pexels.com/photos/268533/pexels-photo-268533.jpeg') center/cover no-repeat fixed;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    nav { margin: 0 !important; padding: 0 !important; }

    .main-heading {
      text-align: center;
      color: white;
      margin: 20px 0;
      font-size: 32px;
      font-weight: bold;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.6);
    }
    .container {
      display: flex;
      flex-wrap: wrap;
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
      gap: 20px;
    }
    .left-section, .right-section {
      flex: 1;
      min-width: 320px;
    }
    .left-section {
      color: white;
      padding: 20px;
      background: rgba(0,0,0,0.7);
      border-radius: 12px;
    }
    .left-section img {
      width: 100%;
      border-radius: 12px;
      margin-bottom: 15px;
    }
    .form-container {
      padding: 30px;
      background: rgba(0,0,0,0.85);
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.4);
      color: #fff;
    }
    .form-container h2 { text-align: center; margin-bottom: 20px; }
    .form-control {
      width: 100%;
      height: 45px;
      padding: 8px 10px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 2px solid transparent;
      font-size: 15px;
      transition: all 0.3s ease;
      background: #fff;
      color: black;
      box-sizing: border-box;
    }
    .form-control:focus {
      border: 2px solid green;
      box-shadow: 0 0 8px rgba(0,255,0,0.5);
      outline: none;
    }
    .password-wrapper { position: relative; }
    .toggle-password {
      position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
      cursor: pointer; font-size: 18px; color: #ccc;
    }
    .btn {
      width: 100%; padding: 12px; border: none; border-radius: 6px;
      background: green; color: white; font-size: 16px; cursor: pointer;
    }
    .btn:hover { background: darkgreen; }
    .message-box {
      padding: 12px; border-radius: 8px;
      text-align: center; margin-bottom: 15px; font-weight: bold;
      animation: fadeIn 0.5s ease;
    }
    .success-box { background: rgba(0, 128, 0, 0.9); color: white; }
    .error-box { background: rgba(200, 0, 0, 0.9); color: white; }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .autocomplete-suggestions {
      background: white; color: black; border: 1px solid #ccc;
      max-height: 150px; overflow-y: auto;
      position: absolute; width: 100%; z-index: 1000;
    }
    .autocomplete-suggestions div { padding: 8px; cursor: pointer; }
    .autocomplete-suggestions div:hover { background: #f0f0f0; }
    .cards-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
      margin: 40px auto;
      max-width: 1200px;
    }
    .card {
      background: rgba(255,255,255,0.9);
      border-radius: 12px;
      padding: 20px;
      width: 280px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      transition: all 3s ease;
    }
    .card:hover {
      box-shadow: 0px 6px 20px green;
      transform: translateY(-10px);
    }
  </style>
</head>
<body>

<h1 class="main-heading">🚚 Book Your Courier Online</h1>

<div class="container">
  <!-- Left Section -->
  <div class="left-section">
    <img src="../img/bookcourier.avif" alt="Courier Service">
    <h2>Fast & Secure Courier Service</h2>
    <p>Book your courier online with ease. We ensure safe, secure, and fast delivery across Pakistan.</p>
  </div>

  <!-- Right Section -->
  <div class="right-section">
    <div class="form-container">
      <h2>🚚 Book Your Courier</h2>

      <!-- ✅ PHP Message Box -->
      <?php if(!empty($message)) echo $message; ?>

      <form id="courierForm" method="POST" action="">
        <input type="text" name="senderName" class="form-control" placeholder="Sender Name">
        <input type="text" name="receiverName" class="form-control" placeholder="Receiver Name">
        <input type="text" name="phone" class="form-control" placeholder="Phone Number">
        <input type="email" name="email" class="form-control" placeholder="Email">

        <div class="password-wrapper">
          <input type="password" id="password" name="password" class="form-control" placeholder="Password">
          <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>

        <div style="position:relative;">
          <input type="text" id="fromDistrict" name="fromDistrict" class="form-control" placeholder="From District">
          <div id="fromSuggestions" class="autocomplete-suggestions"></div>
        </div>
        <div style="position:relative;">
          <input type="text" id="toDistrict" name="toDistrict" class="form-control" placeholder="To District">
          <div id="toSuggestions" class="autocomplete-suggestions"></div>
        </div>

        <input type="text" name="accountNumber" class="form-control" placeholder="Account Number">

        <div style="position:relative;">
          <input type="text" id="paymentMethod" name="paymentMethod" class="form-control" placeholder="Payment Method (EasyPaisa, JazzCash, etc)">
          <div id="paymentSuggestions" class="autocomplete-suggestions"></div>
        </div>

        <div style="position:relative;">
          <input type="text" id="courierMethod" name="courierMethod" class="form-control" placeholder="Courier Method (Normal, Urgent, Special)">
          <div id="courierSuggestions" class="autocomplete-suggestions"></div>
        </div>

        <input type="number" id="weight" name="weight" class="form-control" placeholder="Weight (kg)">
        <label><input type="checkbox" name="urgent" id="urgent"> Urgent (+1000 Rs)</label>
        <input type="text" id="price" name="price" class="form-control" placeholder="Price" readonly>

        <button type="submit" class="btn">Book Now</button>
      </form>
    </div>
  </div>
</div>

<!-- Cards Section -->
<div class="cards-container">
  <div class="card">
    <img src="https://images.pexels.com/photos/4246103/pexels-photo-4246103.jpeg" alt="Fast Delivery">
    <h3>Fast Delivery</h3>
    <p>Get your parcels delivered quickly with our express services.</p>
  </div>
  <div class="card">
    <img src="https://images.pexels.com/photos/6169661/pexels-photo-6169661.jpeg" alt="Safe Packaging">
    <h3>Safe Packaging</h3>
    <p>We ensure safe packaging so your items remain secure.</p>
  </div>
  <div class="card">
    <img src="../img/bookcoriercards3.avif" alt="Nationwide Coverage">
    <h3>Nationwide Coverage</h3>
    <p>Deliveries available across Pakistan with reliability.</p>
  </div>
  <div class="card">
    <img src="../img/bookcourier4.webp" alt="custumer support">
    <h3>24/7 Customer Support</h3>
    <p>📞 "Our support team is always available for you.</p>
  </div>
  <div class="card">
    <img src="../img/bookcoriercards5.avif" alt="Real-Time Tracking">
    <h3>Real-Time Tracking</h3>
    <p>📍 "Track your parcel anytime, anywhere.</p>
  </div>
  <div class="card">
    <img src="../img/bookcoriercards6.avif" alt="Safe Packaging">
    <h3>Safe & Secure Packaging</h3>
    <p>📦 "Every parcel is packed with extra care.</p>
  </div>
  <div class="card">
    <img src="../img/bookcoriercards7.avif" alt="Same Day Delivery">
    <h3>Same Day Delivery</h3>
    <p>⚡ "Get your orders delivered within the same day.</p>
  </div>
  <div class="card">
    <img src="../img/bookcoriercards8.avif" alt="Cash on Delivery">
    <h3>Cash on Delivery (COD)</h3>
    <p>💳 "Pay only when your parcel arrives.</p>
  </div>
</div>

<script>
function togglePassword() {
  let field = document.getElementById("password");
  let icon = document.querySelector(".toggle-password");
  if (field.type === "password") { field.type = "text"; icon.textContent = "🙈"; }
  else { field.type = "password"; icon.textContent = "👁️"; }
}

/* Autocomplete setup */
const districts = ["Attock","Bahawalnagar","Bahawalpur","Bhakkar","Chakwal","Chiniot","DG Khan","Faisalabad","Gujranwala","Gujrat","Lahore","Multan","Rawalpindi","Karachi","Hyderabad","Peshawar","Quetta","Islamabad"];
const payments = ["EasyPaisa","JazzCash","Online Banking","Cash on Delivery"];
const couriers = ["Normal","Urgent","Special"];

function setupAutocomplete(inputId, suggestionsId, list) {
  const input = document.getElementById(inputId);
  const box = document.getElementById(suggestionsId);
  input.addEventListener("input", function() {
    const query = this.value.toLowerCase();
    box.innerHTML = "";
    if (!query) return;
    const matches = list.filter(item => item.toLowerCase().includes(query));
    matches.forEach(m => {
      const div = document.createElement("div");
      div.textContent = m;
      div.onclick = function() { input.value = m; box.innerHTML = ""; };
      box.appendChild(div);
    });
  });
}
setupAutocomplete("fromDistrict","fromSuggestions",districts);
setupAutocomplete("toDistrict","toSuggestions",districts);
setupAutocomplete("paymentMethod","paymentSuggestions",payments);
setupAutocomplete("courierMethod","courierSuggestions",couriers);

/* Price Calculation */
document.getElementById("weight").addEventListener("input", calcPrice);
document.getElementById("urgent").addEventListener("change", calcPrice);
function calcPrice() {
  let w = parseFloat(document.getElementById("weight").value) || 0;
  let urgent = document.getElementById("urgent").checked;
  let price = w * 200;
  if(urgent) price += 1000;
  document.getElementById("price").value = price + " Rs";
}

/* ✅ Message hide + page refresh */
document.addEventListener("DOMContentLoaded", function(){
  let msg = document.getElementById("msgBox");
  if(msg){
    setTimeout(function(){
      msg.style.display = "none"; // Hide message
     window.location.href = window.location.pathname;   // Fresh GET request
    }, 3000);
  }
});
// Form validation
document.getElementById("courierForm").addEventListener("submit", function(e) {
  let sender = document.querySelector("[name='senderName']").value.trim();
  let receiver = document.querySelector("[name='receiverName']").value.trim();
  let phone = document.querySelector("[name='phone']").value.trim();
  let email = document.querySelector("[name='email']").value.trim();

  // Regex rules
  const nameRegex = /^[A-Za-z\s]+$/; // sirf alphabets aur space
  const phoneRegex = /^[0-9]{10,15}$/; // 10–15 digits
  const emailRegex = /^[A-Za-z][A-Za-z0-9._%+-]*@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/; 
  // email suru hamesha letter se

  let errorMsg = "";

  if(!nameRegex.test(sender)) errorMsg = "❌ Sender name must only contain letters and spaces.";
  else if(!nameRegex.test(receiver)) errorMsg = "❌ Receiver name must only contain letters and spaces.";
  else if(!phoneRegex.test(phone)) errorMsg = "❌ Phone must be 10–15 digits only.";
  else if(!emailRegex.test(email)) errorMsg = "❌ Enter a valid email (must start with a letter).";

  if(errorMsg !== ""){
    e.preventDefault(); // stop form
    let msgBox = document.getElementById("msgBox");
    if(!msgBox){
      msgBox = document.createElement("div");
      msgBox.id = "msgBox";
      msgBox.className = "message-box error-box";
      document.querySelector(".form-container").insertBefore(msgBox, document.querySelector("#courierForm"));
    }
    msgBox.innerText = errorMsg;
    msgBox.style.display = "block";

    setTimeout(()=>{ msgBox.style.display="none"; },3000);
  }
});

// ✅ Success/Error message hide + refresh
document.addEventListener("DOMContentLoaded", function(){
  let msg = document.getElementById("msgBox");
  if(msg && msg.classList.contains("success-box")){
    setTimeout(function(){
      msg.style.display = "none";
      window.location.href = window.location.pathname; // refresh after success
    }, 3000);
  }
});

</script>
</body>
</html>
