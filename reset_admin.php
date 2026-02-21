<?php
include 'db.php';
$email = 'admin@gmail.com';
$user = 'Admin Root';
$role = 'admin';
// Ang PHP mismo ang gagawa ng hash para sigurado tayong tama
$pass = password_hash('admin123', PASSWORD_DEFAULT);

// 1. Burahin ang luma
$conn->query("DELETE FROM users WHERE email = '$email'");

// 2. Isalpak ang bago (Verified format)
$stmt = $conn->prepare("INSERT INTO users (username, role, email, password, is_verified) VALUES (?, ?, ?, ?, 1)");
$stmt->bind_param("ssss", $user, $role, $email, $pass);

if($stmt->execute()){
    echo "<h1 style='color:green'>SUCCESS! Admin account is ready.</h1>";
    echo "<p>Email: <b>admin@gmail.com</b><br>Password: <b>admin123</b></p>";
    echo "<p><a href='admin_login.php'>PUMUNTA NA SA LOGIN PAGE</a></p>";
} else {
    echo "Error: " . $conn->error;
}
?>