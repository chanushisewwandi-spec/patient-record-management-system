<?php
$connection = new mysqli("localhost", "root", "", "patient_db");

$record_id = $_GET["record_id"] ?? null;
if (!$record_id) {
    header("Location: medical.php");
    exit;
}

$stmt = $connection->prepare("SELECT * FROM medical_records WHERE record_id = ?");
$stmt->bind_param("i", $record_id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();

if (!$record) {
    header("Location: medical.php");
    exit;
}

$patient_id = $record['patient_id'];
$record_date = $record['record_date'];
$record_type = $record['record_type'];
$record_description = $record['record_description'];
$diagnosis = $record['diagnosis'];
$treatment = $record['treatment'];
$lab_result = $record['lab_result'];
$observations = $record['observations'];
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST["patient_id"];
    $record_date = $_POST["record_date"];
    $record_type = $_POST["record_type"];
    $record_description = $_POST["record_description"];
    $diagnosis = $_POST["diagnosis"];
    $treatment = $_POST["treatment"];
    $lab_result = $_POST["lab_result"];
    $observations = $_POST["observations"];

    if (empty($patient_id) || empty($record_date)) {
        $errorMessage = "Patient ID and Date are required.";
    } else {
        $sql = "UPDATE medical_records SET patient_id=?, record_date=?, record_type=?, record_description=?, diagnosis=?, treatment=?, lab_result=?, observations=? WHERE record_id=?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("ssssssssi", $patient_id, $record_date, $record_type, $record_description, $diagnosis, $treatment, $lab_result, $observations, $record_id);
        $stmt->execute();
        header("Location: medical.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Medical Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('p1.png') no-repeat center center fixed;
            background-size: cover;
        }
        .form-container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            max-width: 800px;
            margin: 50px auto;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2 class="mb-4 text-center">Edit Medical Record</h2>

    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger"><?= $errorMessage ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="row mb-3">
            <div class="col-sm-6">
                <label class="form-label">Patient ID</label>
                <input type="text" class="form-control" name="patient_id" value="<?= htmlspecialchars($patient_id) ?>" required>
            </div>
            <div class="col-sm-6">
                <label class="form-label">Date</label>
                <input type="date" class="form-control" name="record_date" value="<?= htmlspecialchars($record_date) ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Type</label>
            <select name="record_type" class="form-select">
                <option <?= $record_type == "" ? 'selected' : '' ?> value="">-- Select Type --</option>
                <?php
                $types = ["General Check-up", "Emergency", "Follow-up Visit", "Vaccination", "Mental Health", "Dental", "Allergy Report"];
                foreach ($types as $type) {
                    $selected = $record_type == $type ? 'selected' : '';
                    echo "<option value=\"$type\" $selected>$type</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="record_description"><?= htmlspecialchars($record_description) ?></textarea>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <label class="form-label">Diagnosis</label>
                <input type="text" class="form-control" name="diagnosis" value="<?= htmlspecialchars($diagnosis) ?>">
            </div>
            <div class="col-sm-6">
                <label class="form-label">Treatment</label>
                <input type="text" class="form-control" name="treatment" value="<?= htmlspecialchars($treatment) ?>">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <label class="form-label">Lab Result</label>
                <input type="text" class="form-control" name="lab_result" value="<?= htmlspecialchars($lab_result) ?>">
            </div>
            <div class="col-sm-6">
                <label class="form-label">Observations</label>
                <input type="text" class="form-control" name="observations" value="<?= htmlspecialchars($observations) ?>">
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="medical.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Record</button>
        </div>
    </form>
</div>
</body>
</html>
