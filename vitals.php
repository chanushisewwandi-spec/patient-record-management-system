<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'date_recorded';
$sort_order = (isset($_GET['order']) && $_GET['order'] == 'asc') ? 'ASC' : 'DESC';

$allowed_columns = ['full_name', 'bmi', 'date_recorded'];
if (!in_array($sort_column, $allowed_columns)) {
    $sort_column = 'date_recorded';
}

$sql = "SELECT v.*, p.full_name 
        FROM vitals v
        JOIN patients p ON v.patient_id = p.patient_id
        WHERE p.full_name LIKE '%$search%' OR v.patient_id LIKE '%$search%'
        ORDER BY $sort_column $sort_order";

$result = $conn->query($sql);

// Chart data preparation
$bmiLevels = ['Underweight' => 0, 'Normal' => 0, 'Overweight' => 0, 'Obese' => 0];
$pulseLevels = ['Low' => 0, 'Normal' => 0, 'High' => 0];
$bpLevels = ['Low' => 0, 'Normal' => 0, 'Elevated' => 0, 'High' => 0];

if ($result && $result->num_rows > 0) {
    $result->data_seek(0);
    while ($row = $result->fetch_assoc()) {
        // BMI
        $bmi = $row['bmi'];
        if ($bmi < 18.5) $bmiLevels['Underweight']++;
        elseif ($bmi < 25) $bmiLevels['Normal']++;
        elseif ($bmi < 30) $bmiLevels['Overweight']++;
        else $bmiLevels['Obese']++;

        // Pulse
        $pulse = $row['pulse'];
        if ($pulse < 60) $pulseLevels['Low']++;
        elseif ($pulse <= 100) $pulseLevels['Normal']++;
        else $pulseLevels['High']++;

        // BP
        $bp = explode('/', $row['blood_pressure']);
        if (count($bp) == 2 && is_numeric($bp[0]) && is_numeric($bp[1])) {
            $sys = (int)$bp[0];
            $dia = (int)$bp[1];
            if ($sys < 90 || $dia < 60) $bpLevels['Low']++;
            elseif ($sys <= 120 && $dia <= 80) $bpLevels['Normal']++;
            elseif ($sys <= 140 || $dia <= 90) $bpLevels['Elevated']++;
            else $bpLevels['High']++;
        }
    }
    $result->data_seek(0); // Reset pointer for table
}

function getBmiLevel($bmi) {
    if ($bmi < 18.5) return '<span class="badge bg-warning">Underweight</span>';
    elseif ($bmi >= 18.5 && $bmi < 25) return '<span class="badge bg-success">Normal</span>';
    elseif ($bmi >= 25 && $bmi < 30) return '<span class="badge bg-info text-dark">Overweight</span>';
    else return '<span class="badge bg-danger">Obese</span>';
}

function getPulseLevel($pulse) {
    if ($pulse < 60) return '<span class="badge bg-warning">Low</span>';
    elseif ($pulse >= 60 && $pulse <= 100) return '<span class="badge bg-success">Normal</span>';
    else return '<span class="badge bg-danger">High</span>';
}

function getBpLevel($bp) {
    $parts = explode('/', $bp);
    if (count($parts) == 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
        $sys = (int)$parts[0];
        $dia = (int)$parts[1];

        if ($sys < 90 || $dia < 60) return '<span class="badge bg-warning">Low</span>';
        elseif ($sys >= 90 && $sys <= 120 && $dia >= 60 && $dia <= 80) return '<span class="badge bg-success">Normal</span>';
        elseif (($sys > 120 && $sys <= 140) || ($dia > 80 && $dia <= 90)) return '<span class="badge bg-info text-dark">Elevated</span>';
        else return '<span class="badge bg-danger">High</span>';
    }
    return '<span class="badge bg-secondary">Unknown</span>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Vitals Records</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .sidebar { width: 250px; background-color: rgb(0, 16, 107); color: white; min-height: 100vh; }
    .sidebar h5 { text-align: center; background-color: rgb(0, 183, 255); padding: 10px; margin-top: 20px; }
    .sidebar ul { list-style-type: none; padding: 0; }
    .sidebar ul li { padding: 15px; }
    .sidebar ul li a { color: white; text-decoration: none; }
    .sidebar ul li:hover { background-color: #1e3d8f; }
    .content { padding: 30px; background-color: rgb(204, 229, 255); flex: 1; min-height: 100vh; }
    #mobileMenu { background-color: rgb(0, 16, 107); }
    #mobileMenu a { color: white; padding: 10px 15px; display: block; text-decoration: none; }
    #mobileMenu a:hover { background-color: #1e3d8f; }
  </style>
</head>

<body>
<nav class="bg-primary text-white p-2 d-lg-none d-flex justify-content-between align-items-center">
  <button class="btn btn-light" onclick="toggleSidebar()">☰ Menu</button>
</nav>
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

  <div class="content container-fluid p-4">
    <h2 class="text-center mb-4">VITALS RECORDS</h2>
    <form method="GET" class="d-flex mb-3">
      <input type="text" name="search" class="form-control me-2" placeholder="Search by Name or ID" value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="btn btn-primary me-2">Search</button>
      <a href="vitals.php" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Patient ID</th>
            <th><a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'full_name', 'order' => $sort_order == 'ASC' ? 'desc' : 'asc'])) ?>">Patient Name</a></th>
            <th>Height (cm)</th>
            <th>Weight (kg)</th>
            <th><a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'bmi', 'order' => $sort_order == 'ASC' ? 'desc' : 'asc'])) ?>">BMI</a></th>
            <th>Blood Pressure</th>
            <th>Pulse</th>
            <th><a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'date_recorded', 'order' => $sort_order == 'ASC' ? 'desc' : 'asc'])) ?>">Date</a></th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['patient_id']) ?></td>
                <td><?= htmlspecialchars($row['full_name']) ?></td>
                <td><?= htmlspecialchars($row['height_cm']) ?></td>
                <td><?= htmlspecialchars($row['weight_kg']) ?></td>
                <td><?= htmlspecialchars($row['bmi']) ?><br><?= getBmiLevel($row['bmi']) ?></td>
                <td><?= htmlspecialchars($row['blood_pressure']) ?><br><?= getBpLevel($row['blood_pressure']) ?></td>
                <td><?= htmlspecialchars($row['pulse']) ?><br><?= getPulseLevel($row['pulse']) ?></td>
                <td><?= htmlspecialchars($row['date_recorded']) ?></td>
                <td>
                  <a href="edit-vital-form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary mb-1">Edit</a>
                  <a href="delete-vital.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this record?')">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="9" class="text-center">No records found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Charts Section -->
    <h4 class="mt-5 text-center">Vitals Level Overview</h4>
    <div class="row justify-content-center">
      <div class="col-md-4 mb-4">
        <canvas id="bmiChart"></canvas>
      </div>
      <div class="col-md-4 mb-4">
        <canvas id="bpChart"></canvas>
      </div>
      <div class="col-md-4 mb-4">
        <canvas id="pulseChart"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
function toggleSidebar() {
  const menu = document.getElementById('mobileMenu');
  menu.classList.toggle('d-none');
}

// Chart.js Pie Charts
const bmiChart = new Chart(document.getElementById('bmiChart'), {
  type: 'pie',
  data: {
    labels: ['Underweight', 'Normal', 'Overweight', 'Obese'],
    datasets: [{
      data: <?= json_encode(array_values($bmiLevels)) ?>,
      backgroundColor: ['#ffc107', '#28a745', '#17a2b8', '#dc3545']
    }]
  },
  options: {
    plugins: {
      title: {
        display: true,
        text: 'BMI Level Distribution'
      }
    }
  }
});

const pulseChart = new Chart(document.getElementById('pulseChart'), {
  type: 'pie',
  data: {
    labels: ['Low', 'Normal', 'High'],
    datasets: [{
      data: <?= json_encode(array_values($pulseLevels)) ?>,
      backgroundColor: ['#ffc107', '#28a745', '#dc3545']
    }]
  },
  options: {
    plugins: {
      title: {
        display: true,
        text: 'Pulse Level Distribution'
      }
    }
  }
});

const bpChart = new Chart(document.getElementById('bpChart'), {
  type: 'pie',
  data: {
  labels: ['Low', 'Normal', 'Elevated', 'High'],
  datasets: [{
      data: <?= json_encode(array_values($bpLevels)) ?>,
      backgroundColor: ['#ffc107', '#28a745', '#17a2b8', '#dc3545']
    }]
  },
  options: {
    plugins: {
      title: {
        display: true,
        text: 'Blood Pressure Level Distribution'
      }
    }
  }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
