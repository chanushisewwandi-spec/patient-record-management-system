<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($username && $email && $phone && $password) {
        $stmt = $conn->prepare("INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)");
        try {
            $stmt->execute([$username, $email, $phone, $password]);
            header("Location: sign.php?status=registered");
            exit();
        } catch (PDOException $e) {
            header("Location: sign.php?status=regerror");
            exit();
        }
    } else {
        header("Location: sign.php?status=regempty");
        exit();
    }
}
?>
