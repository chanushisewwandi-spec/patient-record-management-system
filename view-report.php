<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";

$connection = new mysqli($servername, $username, $password, $database);
if ($connection->connect_error) die("Connection failed: " . $connection->connect_error);

$record_id = isset($_GET['record_id']) ? intval($_GET['record_id']) : 0;
$record_sql = "SELECT * FROM medical_records WHERE record_id = $record_id";
$record_result = $connection->query($record_sql);
if ($record_result->num_rows == 0) die("Record not found.");
$record = $record_result->fetch_assoc();

$patient_id = $connection->real_escape_string($record['patient_id']);
$patient_sql = "SELECT full_name FROM patients WHERE patient_id = '$patient_id'";
$patient_result = $connection->query($patient_sql);
$patient_name = ($patient_result->num_rows > 0) ? $patient_result->fetch_assoc()['full_name'] : "Unknown";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Medical Report</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 20px;
      background: #e8f1fb;
      color: #003366;
    }
    .report-container {
      max-width: 900px;
      margin: auto;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 51, 102, 0.1);
      padding: 40px 50px;
    }
    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 30px;
      border-bottom: 2px solid #cce0f5;
      padding-bottom: 10px;
      position: relative;
    }
    .header img {
      max-height: 80px;
    }
    .header-title {
      position: absolute;
      left: 0;
      right: 0;
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      color: #004d99;
    }
    .section {
      margin-bottom: 25px;
      padding: 15px;
      background: #f2f7fc;
      border-left: 5px solid #3399ff;
      border-radius: 6px;
    }
    .label {
      font-weight: 600;
      color: #004080;
    }
    .value {
      display: block;
      margin-top: 5px;
      color: #333;
      white-space: pre-wrap;
    }
    .no-print {
      text-align: center;
      margin-top: 30px;
    }
    .btn {
      background: #3399ff;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    .btn:hover {
      background: #267acc;
    }
    @media print {
      .no-print {
        display: none;
      }
      body {
        background: white;
        margin: 0;
      }
      .report-container {
        box-shadow: none;
        padding: 0;
      }
    }
  </style>
</head>
<body>

  <div class="report-container">
    <div class="header">
      <img src="logo.jpg" alt="Logo">
      <div class="header-title">Medical Report</div>
    </div>

    <div class="section">
      <span class="label">Patient ID:</span>
      <span class="value"><?= htmlspecialchars($record['patient_id']) ?></span>

      <span class="label">Full Name:</span>
      <span class="value"><?= htmlspecialchars($patient_name) ?></span>

      <span class="label">Date:</span>
      <span class="value"><?= htmlspecialchars($record['record_date']) ?></span>

      <span class="label">Type:</span>
      <span class="value"><?= htmlspecialchars($record['record_type']) ?></span>

      <span class="label">Description:</span>
      <span class="value"><?= nl2br(htmlspecialchars($record['record_description'])) ?></span>
    </div>

    <div class="section">
      <span class="label">Diagnosis:</span>
      <span class="value"><?= nl2br(htmlspecialchars($record['diagnosis'])) ?></span>
    </div>

    <div class="section">
      <span class="label">Treatment:</span>
      <span class="value"><?= nl2br(htmlspecialchars($record['treatment'])) ?></span>
    </div>

    <div class="section">
      <span class="label">Lab Result:</span>
      <span class="value"><?= nl2br(htmlspecialchars($record['lab_result'])) ?></span>
    </div>

    <div class="section">
      <span class="label">Observations:</span>
      <span class="value"><?= nl2br(htmlspecialchars($record['observations'])) ?></span>
    </div>

    <div class="no-print">
      <button class="btn" onclick="window.print()">🖨️ Print / Save Report</button>
    </div>
  </div>

</body>
</html>
