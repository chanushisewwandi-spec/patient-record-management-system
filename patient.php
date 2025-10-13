<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: sign.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";

$connection = new mysqli($servername, $username, $password, $database);
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$search = isset($_GET['search']) ? $connection->real_escape_string($_GET['search']) : '';
$sql = "SELECT * FROM patients WHERE full_name LIKE '%$search%' OR patient_id LIKE '%$search%'";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Patient Records</title> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .sidebar { width: 250px; background-color: rgb(0, 16, 107); color: white; min-height: 100vh; }
    .sidebar h5 { text-align: center; background-color: rgb(0, 183, 255); padding: 10px; margin-top: 20px; }
    .sidebar ul { list-style-type: none; padding: 0; }
    .sidebar ul li { padding: 15px; }
    .sidebar ul li a { color: white; text-decoration: none; }
    .sidebar ul li:hover { background-color: #1e3d8f; }
    .content { padding: 30px; background-color: rgb(224, 239, 255); flex: 1; }

    #mobileMenu { background-color: rgb(0, 16, 107); }
    #mobileMenu a { color: white; padding: 10px 15px; display: block; text-decoration: none; }
    #mobileMenu a:hover { background-color: #1e3d8f; }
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
  <a href="user.php">User Logs</a>
  <a href="logout.php">Logout</a>
</div>

<div class="d-lg-flex">
  <div class="sidebar d-none d-lg-block">
    <h5>PATIENT RECORDS</h5>
    <ul>
      <li><a href="dashboard.php">Home</a></li>
      <li><a href="patient.php">Patient Records</a></li>
      <li><a href="appointment.php">Appointments</a></li>
      <li><a href="medical.php">Medical History</a></li>
      <li><a href="user.php">User Logs</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>

  <div class="content container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>PATIENT RECORDS</h3>
    </div>

    <form method="GET" class="d-flex mb-3">
      <input type="text" name="search" class="form-control me-2" placeholder="Enter name or ID" value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary me-2">Search</button>
      <a href="patient.php" class="btn btn-secondary">Reset</a>
    </form>

    <a class="btn btn-success mb-3" href="add-patient.php" role="button">+ New Patient</a>
    <a class="btn btn-info mb-3" href="vitals.php" role="button">View Vital Records</a>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>P_ID</th>
            <th>Full Name</th>
            <th>Address</th>
            <th>Date of Birth</th>
            <th>Birth Place</th>
            <th>NIC Number</th>
            <th>Phone</th>
            <th>Emergency Contact</th>
            <th>Relationship</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['patient_id']) ?></td>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['date_of_birth']) ?></td>
            <td><?= htmlspecialchars($row['birth_place']) ?></td>
            <td><?= htmlspecialchars($row['nic_number']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['emergency_contact_name']) ?><br><?= htmlspecialchars($row['emergency_contact_number']) ?></td>
            <td><?= htmlspecialchars($row['relationship']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td>
              <a href="edit-patient.php?patient_id=<?= $row['patient_id'] ?>" class="btn btn-sm btn-primary mb-1">Edit</a>
              <a href="delete-patient.php?patient_id=<?= $row['patient_id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this patient?')">Delete</a>
              <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#vitalsModal" onclick="setPatientId(<?= $row['patient_id'] ?>)">Add Vitals</button>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Vitals Modal -->
<div class="modal fade" id="vitalsModal" tabindex="-1" aria-labelledby="vitalsModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="add-vital.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Vitals</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="patient_id" id="modal_patient_id">

        <div class="mb-2">
          <label>Height (cm)</label>
          <input type="number" step="0.1" name="height_cm" id="height_cm" class="form-control" required>
        </div>

        <div class="mb-2">
          <label>Weight (kg)</label>
          <input type="number" step="0.1" name="weight_kg" id="weight_kg" class="form-control" required>
        </div>

        <div class="mb-2">
          <label>BMI</label>
          <input type="text" name="bmi" id="bmi" class="form-control" readonly>
        </div>

        <div class="mb-2">
          <label>Blood Pressure</label>
          <input type="text" name="blood_pressure" class="form-control" required>
        </div>

        <div class="mb-2">
          <label>Pulse (Heart Rate)</label>
          <input type="number" name="pulse" class="form-control" required>
        </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save Vitals</button>
      </div>
    </form>
  </div>
</div>

<script>
  function toggleSidebar() {
    document.getElementById('mobileMenu').classList.toggle('d-none');
  }

  function setPatientId(id) {
    document.getElementById('modal_patient_id').value = id;
  }

  document.getElementById('height_cm').addEventListener('input', calculateBMI);
  document.getElementById('weight_kg').addEventListener('input', calculateBMI);

  function calculateBMI() {
    const height = parseFloat(document.getElementById('height_cm').value);
    const weight = parseFloat(document.getElementById('weight_kg').value);
    if (height > 0 && weight > 0) {
      const bmi = weight / ((height / 100) ** 2);
      document.getElementById('bmi').value = bmi.toFixed(2);
    } else {
      document.getElementById('bmi').value = '';
    }
  }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
