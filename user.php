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

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT id, username, email, phone, created_at FROM users";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User List</title> 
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
    </ul>
  </div>

  <!-- Main content -->
  <div class="content container-fluid">
      <nav class="navbar navbar-expand-lg bg-body-tertiary mb-3">
        <div class="container-fluid">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="sign.php"><i class="bi bi-arrow-bar-right me-2"></i>Logout</a>
            </li>
          </ul>
        </div>
      </nav>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">ALL USERS</h3>
    </div>

      <!-- Page Content -->
      <div class="card">
        <div class="card-body">
          <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Created At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['created_at']) ?></td>
                    <td>
                    <a href="delete-user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="4">No users found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
          <a href="sign.php" class="btn btn-success mt-3">Back to Registration</a>
        </div>
      </div>
    </div>
  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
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
