<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "patient_db";
$connection = new mysqli($servername, $username, $password, $database);

$id = "";
$full_name = $address = $date_of_birth = $birth_place = $nic_number = $phone = $emergency_contact_name = $emergency_contact_number = $relationship = "";
$errorMessage = "";

// Get patient data by ID
if (isset($_GET["patient_id"])) {
    $id = $_GET["patient_id"];
    $sql = "SELECT * FROM patients WHERE patient_id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $full_name = $row["full_name"];
        $address = $row["address"];
        $date_of_birth = $row["date_of_birth"];
        $birth_place = $row["birth_place"];
        $nic_number = $row["nic_number"];
        $phone = $row["phone"];
        $emergency_contact_name = $row["emergency_contact_name"];
        $emergency_contact_number = $row["emergency_contact_number"];
        $relationship = $row["relationship"];
    } else {
        echo "Patient not found!";
        exit;
    }
}

// Update on form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST["patient_id"];
    $full_name = $_POST["full_name"];
    $address = $_POST["address"];
    $date_of_birth = $_POST["date_of_birth"];
    $birth_place = $_POST["birth_place"];
    $nic_number = $_POST["nic_number"];
    $phone = $_POST["phone"];
    $emergency_contact_name = $_POST["emergency_contact_name"];
    $emergency_contact_number = $_POST["emergency_contact_number"];
    $relationship = $_POST["relationship"];

    if (
        empty($full_name) || empty($address) || empty($date_of_birth) || empty($birth_place) ||
        empty($nic_number) || empty($phone) || empty($emergency_contact_name) || empty($emergency_contact_number) || empty($relationship)
    ) {
        $errorMessage = "All fields are required!";
    } else {
        // Check if NIC belongs to a different patient
        $checkNic = $connection->prepare("SELECT patient_id FROM patients WHERE nic_number = ? AND patient_id != ?");
        $checkNic->bind_param("si", $nic_number, $id);
        $checkNic->execute();
        $checkNic->store_result();

        if ($checkNic->num_rows > 0) {
            $errorMessage = "NIC number already exists for another patient!";
        } else {
            $sql = "UPDATE patients SET 
                        full_name = ?, address = ?, date_of_birth = ?, birth_place = ?, 
                        nic_number = ?, phone = ?, emergency_contact_name = ?, 
                        emergency_contact_number = ?, relationship = ? 
                    WHERE patient_id = ?";
            $stmt = $connection->prepare($sql);
            $stmt->bind_param("sssssssssi", $full_name, $address, $date_of_birth, $birth_place, $nic_number, $phone, $emergency_contact_name, $emergency_contact_number, $relationship, $id);

            if ($stmt->execute()) {
                echo "<script>alert('Patient updated successfully'); window.location.href='patient.php';</script>";
                exit;
            } else {
                $errorMessage = "Error updating record: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit Patient</title>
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

        h2 {
            text-align: center;
            color: #045A8D;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 40px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #045A8D;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #aad1f4;
            border-radius: 10px;
            font-size: 15px;
            background-color: #ffffff;
            box-sizing: border-box;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .btn-row {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            grid-column: 1 / -1;
        }

        button, a.button-link {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            background-color: #0077cc;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        button:hover, a.button-link:hover {
            background-color: #005fa3;
        }

        .alert {
            padding: 10px;
            color: white;
            background-color: #d9534f;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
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
    <h2>Edit Patient Record</h2>

    <?php if (!empty($errorMessage)) echo "<div class='alert'>$errorMessage</div>"; ?>

    <form method="POST" action="edit-patient.php">
        <input type="hidden" name="patient_id" value="<?= htmlspecialchars($id) ?>">
        <div class="form-grid">
            <div>
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>
            </div>
            <div>
                <label>Address</label>
                <input type="text" name="address" value="<?php echo htmlspecialchars($address); ?>" required>
            </div>

            <div>
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth" value="<?php echo htmlspecialchars($date_of_birth); ?>" required>
            </div>
            <div>
                <label>Birth Place</label>
                <input type="text" name="birth_place" value="<?php echo htmlspecialchars($birth_place); ?>" required>
            </div>

            <div>
                <label>NIC Number</label>
                <input type="text" name="nic_number" value="<?php echo htmlspecialchars($nic_number); ?>" required>
            </div>
            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
            </div>

            <div>
                <label>Emergency Contact Name</label>
                <input type="text" name="emergency_contact_name" value="<?php echo htmlspecialchars($emergency_contact_name); ?>" required>
            </div>
            <div>
                <label>Emergency Contact Phone</label>
                <input type="text" name="emergency_contact_number" value="<?php echo htmlspecialchars($emergency_contact_number); ?>" required>
            </div>

            <div class="full-width">
                <label>Relationship</label>
                <input type="text" name="relationship" value="<?php echo htmlspecialchars($relationship); ?>" required>
            </div>

            <div class="btn-row">
                <button type="submit">Submit</button>
                <a href="patient.php" class="button-link">Cancel</a>
            </div>
        </div>
    </form>
</div>
</body>
</html>
