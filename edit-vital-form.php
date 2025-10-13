<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$sql = "SELECT * FROM vitals WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$vital = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Vital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
        body {
            background-image: url('p2.jpg');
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

        h3 {
            text-align: center;
            color: #045A8D;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 40px;
        }
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
</style>
</head>
<body>
<div class="form-container">
  <h3>Edit Vital Record</h3>
  <form action="edit-vital.php" method="POST">
    <input type="hidden" name="id" value="<?= $vital['id'] ?>">
    <div class="form-grid">
    <div class="mb-3">
      <label>Height (cm)</label>
      <input type="number" step="0.1" name="height_cm" value="<?= $vital['height_cm'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Weight (kg)</label>
      <input type="number" step="0.1" name="weight_kg" value="<?= $vital['weight_kg'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Blood Pressure</label>
      <input type="text" name="blood_pressure" value="<?= $vital['blood_pressure'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Pulse (Heart Rate)</label>
      <input type="number" name="pulse" value="<?= $vital['pulse'] ?>" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="vitals.php" class="btn btn-secondary">Back</a>
    </div>
  </form>
</div>
</body>
</html>
