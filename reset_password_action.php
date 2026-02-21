<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Unauthorized"; exit;
}

$email  = trim($_POST['email']  ?? '');
$n_pass = trim($_POST['n_pass'] ?? '');
$c_pass = trim($_POST['c_pass'] ?? '');

if (empty($email) || empty($n_pass) || empty($c_pass)) {
    echo "Please fill in all fields."; exit;
}

if ($n_pass !== $c_pass) {
    echo "Passwords do not match."; exit;
}

if (strlen($n_pass) < 6) {
    echo "Password must be at least 6 characters."; exit;
}

$hashed = password_hash($n_pass, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "UPDATE users SET password = ?, verification_code = NULL, code_expiry = NULL WHERE email = ?"
);
$stmt->bind_param("ss", $hashed, $email);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo "success";
} else {
    echo "Error: Could not update password. Please try again.";
}

$stmt->close();
?>