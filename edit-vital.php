<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $height_cm = $_POST['height_cm'];
    $weight_kg = $_POST['weight_kg'];
    $blood_pressure = $_POST['blood_pressure'];
    $pulse = $_POST['pulse'];
    $bmi = $height_cm > 0 ? $weight_kg / (($height_cm / 100) ** 2) : 0;

    $sql = "UPDATE vitals SET height_cm=?, weight_kg=?, blood_pressure=?, bmi=?, pulse=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ddsdii", $height_cm, $weight_kg, $blood_pressure, $bmi, $pulse, $id);

    if ($stmt->execute()) {
        header("Location: vitals.php?update=1");
    } else {
        echo "Update failed: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
