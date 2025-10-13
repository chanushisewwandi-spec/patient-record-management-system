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

$connection = new mysqli($servername, $username, $password, $database);
if ($connection->connect_error) die("Connection failed: " . $connection->connect_error);

$search = isset($_GET['search']) ? $connection->real_escape_string($_GET['search']) : '';
$sql = "SELECT * FROM medical_records WHERE patient_id LIKE '%$search%'";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Medical Records</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .sidebar { width: 250px; background-color: rgb(0, 16, 107); color: white; height: auto; min-height: 100vh; }
    .sidebar h5 { text-align: center; background-color: rgb(0, 183, 255); padding: 10px; margin-top: 20px; }
    .sidebar ul { list-style-type: none; padding: 0; }
    .sidebar ul li { padding: 15px; }
    .sidebar ul li a { color: white; text-decoration: none; }
    .sidebar ul li:hover { background-color: #1e3d8f; }
    .content { padding: 30px; background-color: rgb(224, 239, 255); flex: 1; min-height: 100vh; }
    /* Mobile toggle */
    #mobileMenu {
      background-color: rgb(0, 16, 107);
    }

    #mobileMenu a {
      color: white;
      padding: 10px 15px;
      display: block;
      text-decoration: none;
    }

    #mobileMenu a:hover {
      background-color: #1e3d8f;
    } 
  </style>
</head>

<body>
<!-- Top navbar for mobile -->
<nav class="bg-primary text-white p-2 d-lg-none d-flex justify-content-between align-items-center">
  <button class="btn btn-light" onclick="toggleSidebar()">☰ Menu</button>
</nav>

<!-- Mobile menu -->
<div id="mobileMenu" class="d-none d-lg-none">
  <a href="dashboard.php">Home</a>
  <a href="patient.php">Patient Records</a>
  <a href="appointment.php">Appointments</a>
  <a href="medical.php">Medical History</a>
  <a href="vitals.php">Vital Records</a>
  <a href="user.php">User Logs</a>
  <a href="logout.php">Logout</a>
</div>

  <!-- Page layout -->
<div class="d-lg-flex">
  <!-- Sidebar for desktop -->
  <div class="sidebar d-none d-lg-block">
    <h5>PATIENT RECORDS</h5>
    <ul>
      <li><a href="dashboard.php">Home</a></li>
      <li><a href="patient.php">Patient Records</a></li>
      <li><a href="appointment.php">Appointments</a></li>
      <li><a href="medical.php">Medical History</a></li>
      <li><a href="vitals.php">Vital Records</a></li>
      <li><a href="user.php">User Logs</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>

  <!-- Main content -->
  <div class="content container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">MEDICAL RECORDS</h3>
    </div>

    <form method="GET" class="d-flex mb-3">
      <input type="text" name="search" class="form-control me-2" placeholder="Enter Patient ID" value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary me-2">Search</button>
      <a href="medical.php" class="btn btn-secondary">Reset</a>
    </form>

    <a class="btn btn-success mb-3" href="add-medical.php">+ New Medical</a>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Record ID</th>
            <th>Patient ID</th>
            <th>Date</th>
            <th>Type</th>
            <th>Description</th>
            <th>Diagnosis</th>
            <th>Treatment</th>
            <th>Lab Result</th>
            <th>Observations</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['record_id'] ?></td>
            <td><?= $row['patient_id'] ?></td>
            <td><?= $row['record_date'] ?></td>
            <td><?= $row['record_type'] ?></td>
            <td><?= $row['record_description'] ?></td>
            <td><?= $row['diagnosis'] ?></td>
            <td><?= $row['treatment'] ?></td>
            <td><?= $row['lab_result'] ?></td>
            <td><?= $row['observations'] ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
              <a href="edit-medical.php?record_id=<?= $row['record_id'] ?>" class="btn btn-sm btn-primary mb-1">Edit</a>
              <a href="delete-medical.php?record_id=<?= $row['record_id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this record?')">Delete</a>
              <a href="view-report.php?record_id=<?= $row['record_id'] ?>" target="_blank" class="btn btn-sm btn-info mb-1">Report</a>
            </td>

          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>

<script>
  function toggleSidebar() {
    document.getElementById('mobileMenu').classList.toggle('d-none');
  }

  document.addEventListener('DOMContentLoaded', function() {
    const events = [];
  });
</script>
</html>
