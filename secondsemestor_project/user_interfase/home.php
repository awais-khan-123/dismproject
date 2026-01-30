<?php include "nav.php";?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Courier Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* Carousel Images */
    .carousel-item img {
      height: 100%;
      object-fit: cover;
    }
    

    /* Features */
    .feature-box {
      padding: 30px;
      text-align: center;
      transition: 0.3s;
    }
    .feature-box:hover {
      transform: translateY(-8px);
      box-shadow: 0px 6px 20px rgba(0,0,0,0.15);
    }
    .feature-box i {
      font-size: 2.5rem;
      color: #0d6efd;
      margin-bottom: 15px;
    }

    /* Services */
    .service-card img {
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
    }
  </style>
</head>
<body>

<!-- Carousel Section -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../img/register.avif" class="d-block w-100" alt="Courier 1">
      <div class="carousel-caption d-none d-md-block">
        <h1 class="fw-bold">Fast & Reliable Courier Service</h1>
        <p>Delivering parcels safely to your loved ones.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="../img/carousal4.avif" class="d-block w-100" alt="Courier 2">
      <div class="carousel-caption d-none d-md-block">
        <h1 class="fw-bold">Nationwide Delivery</h1>
        <p>Quick deliveries across all major cities.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="../img/carousal3.avif" class="d-block w-100" alt="Courier 3">
      <div class="carousel-caption d-none d-md-block">
        <h1 class="fw-bold">International Shipping</h1>
        <p>Connecting you to the world with global shipping.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Features -->
<section class="container my-5">
  <div class="row">
    <div class="col-md-4 feature-box">
      <i class="fas fa-box"></i>
      <h4>Easy Booking</h4>
      <p>Quickly book your courier online with just a few clicks.</p>
    </div>
    <div class="col-md-4 feature-box">
      <i class="fas fa-search-location"></i>
      <h4>Live Tracking</h4>
      <p>Track your shipment status anytime with real-time updates.</p>
    </div>
    <div class="col-md-4 feature-box">
      <i class="fas fa-headset"></i>
      <h4>24/7 Support</h4>
      <p>We are always available to assist you with your queries.</p>
    </div>
  </div>
</section>

<!-- Services -->
<section class="container my-5">
  <h2 class="text-center mb-4">Our Services</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card service-card">
        <img src="../img/home_img2.jpg" class="card-img-top" alt="Local Delivery">
        <div class="card-body">
          <h5 class="card-title">Local Delivery</h5>
          <p class="card-text">Fast and secure courier delivery within your city.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card service-card">
        <img src="../img/homeimg1.jpeg" class="card-img-top" alt="National Delivery">
        <div class="card-body">
          <h5 class="card-title">National Delivery</h5>
          <p class="card-text">Deliver parcels safely across different states. And our </p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card service-card">
        <img src="../img/home_img3.jpg" class="card-img-top" alt="International Shipping">
        <div class="card-body">
          <h5 class="card-title">International Shipping</h5>
          <p class="card-text">Send your packages worldwide with guaranteed safety.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
