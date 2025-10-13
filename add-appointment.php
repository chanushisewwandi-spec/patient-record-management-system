<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";

$connection = new mysqli($servername, $username, $password, $database);
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Generate custom appointment_id like A-001
$result = $connection->query("SELECT appointment_id FROM appointments ORDER BY appointment_id DESC LIMIT 1");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $lastId = intval(substr($row['appointment_id'], 2)); // remove "A-"
    $newId = 'A-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
} else {
    $newId = 'A-001';
}

$success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $newId;
    $patient_id = $_POST["patient_id"];
    $date = $_POST["appointment_date"];
    $time = $_POST["appointment_time"];
    $type = $_POST["appointment_type"];
    $status = $_POST["status"];
    $notes = $_POST["notes"];

    $sql = "INSERT INTO appointments (appointment_id, patient_id, appointment_date, appointment_time, appointment_type, status, notes, created_at)
            VALUES ('$appointment_id', '$patient_id', '$date', '$time', '$type', '$status', '$notes', NOW())";

    if ($connection->query($sql) === TRUE) {
        $success = "Appointment added successfully.";
        header("Location: appointment.php"); // redirect to the appointment list
        exit;
    } else {
        $success = "Error: " . $connection->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('p4.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .form-container {
            background-color: rgba(240, 248, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            max-width: 600px;
            margin: 20px auto;
        }
    </style>
</head>
<body class="bg-light">
<div class="form-container">
    <h2>Add New Appointment</h2>

    <?php if ($success): ?>
        <div class="alert alert-info"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="appointment_id" class="form-label">Appointment ID</label>
            <input type="text" class="form-control" id="appointment_id" name="appointment_id" value="<?= $newId ?>" disabled>
        </div>
        <div class="mb-3">
            <label for="patient_id" class="form-label">Patient ID</label>
            <input type="text" class="form-control" id="patient_id" name="patient_id" required>
        </div>
        <div class="row mb-3">
            <div class="col">
            <label for="appointment_date" class="form-label">Date</label>
            <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
        </div>
        <div class="col">
            <label for="appointment_time" class="form-label">Time</label>
            <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
        </div>
    </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select class="form-select" name="appointment_type" required>
                <option value="General Check-up">General Check-up</option>
                <option value="Emergency">Emergency</option>
                <option value="Follow-up Visit">Follow-up Visit</option>
                <option value="Vaccination">Vaccination</option>
                <option value="Mental Health">Mental Health</option>
                <option value="Dental">Dental</option>
                <option value="Allergy Report">Allergy Report</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="Scheduled">Scheduled</option>
                <option value="Completed">Completed</option>
                <option value="Canceled">Canceled</option>
            </select>
        </div>
        <div class="mb-2">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Add Appointment</button>
        <a href="appointment.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
