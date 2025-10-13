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

$connection = new mysqli("localhost", "root", "", "patient_db");
if ($connection->connect_error) die("Connection failed: " . $connection->connect_error);

$search = isset($_GET['search']) ? $connection->real_escape_string($_GET['search']) : '';
$sql = "SELECT * FROM appointments WHERE appointment_id LIKE '%$search%' OR appointment_date LIKE '%$search%'";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Appointments</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />

  <style>
    body {
      background-color: rgb(224, 239, 255);
    }

    .sidebar { width: 250px; background-color: rgb(0, 16, 107); color: white; height: auto; min-height: 100vh; }
    .sidebar h5 { text-align: center; background-color: rgb(0, 183, 255); padding: 10px; margin-top: 20px; }
    .sidebar ul { list-style-type: none; padding: 0; }
    .sidebar ul li { padding: 15px; }
    .sidebar ul li a { color: white; text-decoration: none; display: block; }
    .sidebar ul li:hover { background-color: #1e3d8f; }
    .content { padding: 30px; background-color: rgb(224, 239, 255); flex: 1; min-height: 100vh; }

    #calendar {
      background: white;
      border-radius: 0.5rem;
      padding: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    .fc .fc-button {
      background-color: #007bff;
      color: white;
      border: none;
    }

    .fc .fc-daygrid-event {
      background-color: red;
      border: none;
      color: white;
      font-size: 0.85rem;
      border-radius: 3px;
    }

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
      <h3 class="mb-0">APPOINTMENT RECORDS</h3>
    </div>

    <form class="d-flex mb-3" method="GET">
      <input type="text" name="search" class="form-control me-2" placeholder="Search by ID or Date" value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary me-2">Search</button>
      <a href="appointment.php" class="btn btn-secondary">Reset</a>
    </form>

    <a class="btn btn-success mb-3" href="add-appointment.php">+ New Appointment</a>

    <div class="row">
      <div class="col-lg-6 mb-3">
        <div id="calendar"></div>
      </div>
      <div class="col-lg-6">
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="table-dark">
              <tr>
                <th>ID</th><th>Patient ID</th><th>Date</th><th>Time</th><th>Type</th>
                <th>Status</th><th>Notes</th><th>Created At</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['appointment_id'] ?></td>
                <td><?= $row['patient_id'] ?></td>
                <td><?= $row['appointment_date'] ?></td>
                <td><?= $row['appointment_time'] ?></td>
                <td><?= $row['appointment_type'] ?></td>
                <td><?= $row['status'] ?></td>
                <td><?= $row['notes'] ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                  <a href="edit-appointment.php?appointment_id=<?= $row['appointment_id'] ?>" class="btn btn-sm btn-primary mb-1">Edit</a>
                  <a href="delete-appointment.php?appointment_id=<?= $row['appointment_id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
  function toggleSidebar() {
    document.getElementById('mobileMenu').classList.toggle('d-none');
  }

  document.addEventListener('DOMContentLoaded', function() {
    const events = [];

    <?php
    $eventsQuery = $connection->query("SELECT appointment_id, patient_id, appointment_date, appointment_time, appointment_type, status FROM appointments");
    while ($row = $eventsQuery->fetch_assoc()) {
        $title = $row['appointment_type'] . ' (' . $row['status'] . ')';
        $desc = "Patient: " . $row['patient_id'] . " Time: " . $row['appointment_time'];
        echo "events.push({ title: '$title\\n$desc', start: '{$row['appointment_date']}', url: 'edit-appointment.php?appointment_id={$row['appointment_id']}' });\n";
    }
    ?>

    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
      initialView: 'dayGridMonth',
      height: 'auto',
      headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      events: events,
      eventDisplay: 'block',
    });

    calendar.render();
  });
</script>
</body>
</html>
