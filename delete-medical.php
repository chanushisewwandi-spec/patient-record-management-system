<?php
if (isset($_GET["record_id"])) {
    $record_id = $_GET["record_id"];

    $connection = new mysqli("localhost", "root", "", "patient_db");
    $connection->query("DELETE FROM medical_records WHERE record_id = $record_id");
}

header("location: medical.php");
exit;
?>
