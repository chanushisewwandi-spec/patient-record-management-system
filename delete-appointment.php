<?php
if (isset($_GET["appointment_id"])) {
    $appointment_id = ($_GET["appointment_id"]);

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "patient_db";

    $connection = new mysqli($servername, $username, $password, $database);

    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    $stmt = $connection->prepare("DELETE FROM appointments WHERE appointment_id = ?");
    $stmt->bind_param("s", $appointment_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: appointment.php");
exit;
