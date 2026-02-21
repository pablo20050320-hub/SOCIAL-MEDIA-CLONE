<?php
include 'db.php';
$email = 'admin@gmail.com';
$user = 'Admin Root';
$pass = password_hash('admin123', PASSWORD_DEFAULT);
$role = 'admin';

$conn->query("DELETE FROM users WHERE email='$email'");
$conn->query("INSERT INTO users (username, role, email, password, is_verified) VALUES ('$user', '$role', '$email', '$pass', 1)");

echo "<h1>DONE! Admin account reset to admin123.</h1>";
?>