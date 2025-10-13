<?php
if (isset($_GET["patient_id"])) {
    $patient_id = $_GET["patient_id"];

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "patient_db";

    // Create connection
    $connection = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    // Prepare and execute the delete statement
    $sql = "DELETE FROM patients WHERE patient_id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $patient_id); // Assuming patient_id is an integer
    $stmt->execute();

    // Redirect to patient.php
    header("Location: patient.php");
    exit;
}
?>
