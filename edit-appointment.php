<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";

$connection = new mysqli($servername, $username, $password, $database);
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$appointment_id = $patient_id = $appointment_date = $appointment_time = $appointment_type = $status = $notes = "";
$errorMessage = $successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (!isset($_GET["appointment_id"])) {
        header("location: appointment.php");
        exit;
    }

    $appointment_id = $_GET["appointment_id"];

    $stmt = $connection->prepare("SELECT * FROM appointments WHERE appointment_id = ?");
    $stmt->bind_param("s", $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $patient_id = $row["patient_id"];
        $appointment_date = $row["appointment_date"];
        $appointment_time = $row["appointment_time"];
        $appointment_type = $row["appointment_type"];
        $status = $row["status"];
        $notes = $row["notes"];
    } else {
        header("location: appointment.php");
        exit;
    }

    $stmt->close();
} else {
    $appointment_id = $_POST["appointment_id"];
    $patient_id = $_POST["patient_id"];
    $appointment_date = $_POST["appointment_date"];
    $appointment_time = $_POST["appointment_time"];
    $appointment_type = $_POST["appointment_type"];
    $status = $_POST["status"];
    $notes = $_POST["notes"];

    if (empty($appointment_id) || empty($patient_id) || empty($appointment_date) || empty($appointment_time) || empty($appointment_type) || empty($status)) {
        $errorMessage = "All required fields must be filled.";
    } else {
        $stmt = $connection->prepare("UPDATE appointments SET patient_id = ?, appointment_date = ?, appointment_time = ?, appointment_type = ?, status = ?, notes = ? WHERE appointment_id = ?");
        $stmt->bind_param("sssssss", $patient_id, $appointment_date, $appointment_time, $appointment_type, $status, $notes, $appointment_id);

        if ($stmt->execute()) {
            $stmt->close();
            header("location: appointment.php");
            exit;
        } else {
            $errorMessage = "Update failed: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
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
            margin: 60px auto;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="form-container">
        <h2 class="text-center mb-4">Edit Appointment</h2>
        <form method="POST">
            <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($appointment_id) ?>">
            <div class="mb-3">
                <label>Patient ID</label>
                <input type="text" name="patient_id" class="form-control" value="<?= htmlspecialchars($patient_id) ?>" required>
            </div>
            <div class="row mb-3">
                <div class="col">
                    <label>Date</label>
                    <input type="date" name="appointment_date" class="form-control" value="<?= htmlspecialchars($appointment_date) ?>" required>
                </div>
                <div class="col">
                    <label>Time</label>
                    <input type="time" name="appointment_time" class="form-control" value="<?= htmlspecialchars($appointment_time) ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Type</label>
                <select class="form-select" id="appointment_type" name="appointment_type" required>
                    <option value="General Check-up" <?= $appointment_type == "General Check-up" ? 'selected' : '' ?>>General Check-up</option>
                    <option value="Emergency" <?= $appointment_type == "Emergency" ? 'selected' : '' ?>>Emergency</option>
                    <option value="Follow-up Visit" <?= $appointment_type == "Follow-up Visit" ? 'selected' : '' ?>>Follow-up Visit</option>
                    <option value="Vaccination" <?= $appointment_type == "Vaccination" ? 'selected' : '' ?>>Vaccination</option>
                    <option value="Mental Health" <?= $appointment_type == "Mental Health" ? 'selected' : '' ?>>Mental Health</option>
                    <option value="Dental" <?= $appointment_type == "Dental" ? 'selected' : '' ?>>Dental</option>
                    <option value="Allergy Report" <?= $appointment_type == "Allergy Report" ? 'selected' : '' ?>>Allergy Report</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="Scheduled" <?= $status == "Scheduled" ? 'selected' : '' ?>>Scheduled</option>
                    <option value="Completed" <?= $status == "Completed" ? 'selected' : '' ?>>Completed</option>
                    <option value="Canceled" <?= $status == "Canceled" ? 'selected' : '' ?>>Canceled</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Notes</label>
                <textarea name="notes" class="form-control"><?= htmlspecialchars($notes) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Appointment</button>
            <a href="appointment.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>
