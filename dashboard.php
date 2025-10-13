<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: sign.php");
    exit();
}

// Prevent browser back after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";

$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$patientQuery = "SELECT COUNT(*) as total_patients FROM patients";
$patientResult = mysqli_query($conn, $patientQuery);
$patientData = mysqli_fetch_assoc($patientResult);

$appointmentQuery = "SELECT COUNT(*) as total_appointments FROM appointments";
$appointmentResult = mysqli_query($conn, $appointmentQuery);
$appointmentData = mysqli_fetch_assoc($appointmentResult);

$userQuery = "SELECT COUNT(*) as total_users FROM users";
$userResult = mysqli_query($conn, $userQuery);
$userData = mysqli_fetch_assoc($userResult);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - Patient Record System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    * {
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-color: #f2f8ff;
    }

    /* Navbar */
    .navbar {
      background-color: #00106b;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 10px 20px;
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 1001;
    }

    .navbar .logo {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      animation: logoSpin 6s infinite linear;
    }

    @keyframes logoSpin {
      0% { transform: rotate(0); }
      100% { transform: rotate(360deg); }
    }

    .navbar ul {
      list-style: none;
      padding-left: 0;
      margin: 0;
      display: flex;
      gap: 25px;
    }

    .navbar ul li a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      transition: all 0.3s ease-in-out;
    }

    .navbar ul li a:hover {
      color: #fedd00;
    }

    .img-container {
      margin-top: 100px; /* Push down to avoid overlap with fixed navbar */
      overflow: hidden;
      height: 300px;
      position: relative;
      z-index: 0;
    }

    .img-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      animation: slide 10s infinite alternate;
    }

    @keyframes slide {
      0% { transform: translateX(0); }
      33% { transform: translateX(-50%); }
      66% { transform: translateX(-100%); }
      100% { transform: translateX(-150%); }
    }

    .content-box {
      margin-top: -40px;
      background:rgb(213, 234, 254);
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      max-width: 1000px;
      margin-left: auto;
      margin-right: auto;
      position: relative;
      z-index: 1;
      text-align: center;
    }

    .content-box h2 {
      color: #00106b;
      font-weight: bold;
    }

    .content-box h1 {
      color: #333;
      font-size: 1.8rem;
      margin-bottom: 25px;
    }

    .card-stat {
        background: #007bff;
        color: white;
        border-radius: 12px;
        padding: 25px 30px;
        transition: transform 0.3s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-stat:hover {
        transform: translateY(-5px);
    }

    .card-stat h3 {
        font-size: 1.2rem;
        margin: 0;
    }

    .card-stat p {
        font-size: 2rem;
        font-weight: bold;
        margin: 5px 0 0 0;
    }

    .card-stat .icon-right {
        font-size: 2.5rem;
    }

    .green-card {
        background-color: #28a745;
    }


    @media (max-width: 768px) {
      .card-stat i {
        font-size: 1.8rem;
      }

      .content-box h1 {
        font-size: 1.5rem;
      }
    }

    /* Mobile Sidebar from Bottom */
    #mobileMenu {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: rgb(49, 135, 255);
      transform: translateY(100%);
      transition: transform 0.3s ease-in-out;
      z-index: 1000;
    }

    #mobileMenu.show {
      transform: translateY(0);
    }

    #mobileMenu a {
      color: white;
      display: block;
      padding: 12px 16px;
      font-size: 1.1rem;
      text-decoration: none;
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    #mobileMenu a:hover {
      background-color: #003c9e;
    }

    @media (min-width: 992px) {
      #mobileMenu {
        display: none !important;
      }
    }
  </style>
</head>
<body>

<!-- Mobile Top Navbar -->
<nav class="navbar d-lg-none d-flex justify-content-between align-items-center">
  <img src="logo.jpg" class="logo" alt="Logo">
  <button class="btn btn-warning" onclick="toggleSidebar()">☰ Menu</button>
</nav>

<!-- Image Section -->
<div class="img-container d-flex">
  <img src="p1.png" alt="Image 1">
  <img src="p3.jpg" alt="Image 2">
  <img src="p2.jpg" alt="Image 3">
  <img src="p1.png" alt="Image 4">
  <img src="p3.jpg" alt="Image 5">
</div>

<!-- Mobile Sidebar -->
<div id="mobileMenu">
  <a href="dashboard.php">Home</a>
  <a href="patient.php">Patient Records</a>
  <a href="appointment.php">Appointments</a>
  <a href="medical.php">Medical History</a>
  <a href="vitals.php">Vital Records</a>
  <a href="user.php">Users</a>
  <a href="logout.php">Logout</a>
</div>

<!-- Desktop Navbar -->
<nav class="navbar d-none d-lg-flex justify-content-between align-items-center">
  <div class="d-flex align-items-center gap-3">
    <img src="logo.jpg" class="logo" alt="Logo">
    <span class="text-white fw-bold fs-5">Record System</span>
  </div>
  <ul class="d-flex">
    <li><a href="dashboard.php">Home</a></li>
    <li><a href="patient.php">Patient Records</a></li>
    <li><a href="appointment.php">Appointments</a></li>
    <li><a href="medical.php">Medical History</a></li>
    <li><a href="vitals.php">Vital Records</a></li>
    <li><a href="user.php">Users</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<!-- Main Content -->
<div class="container my-5">
  <div class="content-box">
    <h2>Welcome to</h2>
    <h1>PATIENT RECORD MANAGEMENT SYSTEM</h1>

<div class="row justify-content-center mt-4">
  <div class="col-md-4 mb-3">
    <div class="card-stat d-flex justify-content-between align-items-center">
      <div class="text-start">
        <h3>Total Patients</h3>
        <p><?php echo $patientData['total_patients']; ?></p>
      </div>
      <i class="bi bi-person-fill icon-right"></i>
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <div class="card-stat d-flex justify-content-between align-items-center green-card">
      <div class="text-start">
        <h3>Total Appointments</h3>
        <p><?php echo $appointmentData['total_appointments']; ?></p>
      </div>
      <i class="bi bi-calendar-check-fill icon-right"></i>
    </div>
  </div>
<div class="col-md-4 mb-3">
  <div class="card-stat d-flex justify-content-between align-items-center" style="background-color:#ffc107;">
    <div class="text-start">
      <h3>Total Users</h3>
      <p><?php echo $userData['total_users']; ?></p>
    </div>
    <i class="bi bi-people-fill icon-right"></i>
  </div>
</div>

</div>

</div>
</div>

<script>
  function toggleSidebar() {
    document.getElementById('mobileMenu').classList.toggle('show');
  }
</script>

</body>
</html>
