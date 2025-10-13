<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$patient_id = $_POST['patient_id'];
$height_cm = $_POST['height_cm'];
$weight_kg = $_POST['weight_kg'];
$blood_pressure = $_POST['blood_pressure'];
$pulse = $_POST['pulse'];

// BMI calculation
$bmi = $height_cm > 0 ? $weight_kg / (($height_cm / 100) ** 2) : 0;
$date_recorded = date('Y-m-d');

$sql = "INSERT INTO vitals (patient_id, height_cm, weight_kg, blood_pressure, bmi, pulse, date_recorded)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iddsdis", $patient_id, $height_cm, $weight_kg, $blood_pressure, $bmi, $pulse, $date_recorded);

if ($stmt->execute()) {
    header("Location: vitals.php?success=1");
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
