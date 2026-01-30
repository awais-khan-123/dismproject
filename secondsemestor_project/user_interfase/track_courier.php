<?php include "nav.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Track Courier</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
        background: url('../img/track\ couriar1.jpg') 
              no-repeat center center/cover;
      min-height: 100vh;
    }

    /* Track form ka container */
    .track-box {
      background: rgba(0,0,0,0.85);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.3);
      width: 350px;
      text-align: center;
      animation: fadeIn 1s ease-in-out;
      margin: 50px auto;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      margin-bottom: 20px;
      color: white;
    }

    .track-box input {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border: 2px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      transition: 0.3s;
    }

    .track-box input:focus {
      border-color: #4CAF50;
      outline: none;
      box-shadow: 0px 0px 8px #4CAF50;
    }

    .track-box button {
      background: green;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s;
      margin-top: 10px;
    }

    .track-box button:hover {
      background:darkgreen;
      color: gray;
      transform: translateY(-2px);
    }

    .message {
      margin-top: 15px;
      font-size: 14px;
      font-weight: bold;
    }

    .error { color: red; }
    .success { color: green; }

    .tracking-info {
      margin-top: 20px;
      background: #f4f4f4;
      padding: 15px;
      border-radius: 10px;
      text-align: left;
      display: none;
    }

    /* Google Map Section */
    .sitemap {
      margin: 50px auto;
      width: 80%;
      height: 400px;
      border: 3px solid #333;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.3);
    }

    .sitemap h3 {
      text-align: center;
      margin-bottom: 10px;
      color: white;
    }
  </style>
</head>
<body>

  <div class="track-box">
    <h2>📦 Track Your Courier</h2>
    <form id="trackForm">
      <input type="text" id="trackingId" placeholder="Enter Tracking ID">
      <button type="submit">Track Now</button>
      <div class="message" id="message"></div>
    </form>

    <div class="tracking-info" id="trackingInfo">
      <h3>Tracking Details:</h3>
      <p><strong>Tracking ID:</strong> 123456</p>
      <p><strong>Sender:</strong> Ali Khan</p>
      <p><strong>Receiver:</strong> Ahmed Raza</p>
      <p><strong>From:</strong> Lahore</p>
      <p><strong>To:</strong> Karachi</p>
      <p><strong>Status:</strong> 🚚 In Transit</p>
    </div>
  </div>

  <!-- Google Map (World Map as Site Map) -->
  <div class="sitemap">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d26246711.09323758!2d20!3d20!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1635172958657!5m2!1sen!2s" 
      width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
  </div>

  <script>
    const form = document.getElementById('trackForm');
    const trackingId = document.getElementById('trackingId');
    const message = document.getElementById('message');
    const trackingInfo = document.getElementById('trackingInfo');

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      message.textContent = "";
      trackingInfo.style.display = "none";

      if (trackingId.value.trim() === "") {
        message.textContent = "❌ Please enter your Tracking ID!";
        message.className = "message error";
      } else if (trackingId.value.trim() === "123456") {
        message.textContent = "✅ Tracking Found Successfully!";
        message.className = "message success";
        trackingInfo.style.display = "block";
      } else {
        message.textContent = "❌ Tracking ID not found!";
        message.className = "message error";
      }
    });
  </script>

</body>
</html>
