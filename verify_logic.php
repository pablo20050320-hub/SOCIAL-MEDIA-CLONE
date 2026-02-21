<?php
ob_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean(); echo "Unauthorized"; exit;
}

$email = trim($_POST['email'] ?? '');
$otp   = trim($_POST['otp']   ?? '');

if (empty($email) || empty($otp)) {
    ob_clean(); echo "Missing required fields."; exit;
}

// Use prepared statement — prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND verification_code = ? LIMIT 1");
$stmt->bind_param("ss", $email, $otp);
$stmt->execute();
$res = $stmt->get_result();

if ($u = $res->fetch_assoc()) {
    $now     = new DateTime();
    $expiry  = new DateTime($u['code_expiry']);
    if ($now > $expiry) {
        ob_clean(); echo "Code has expired. Please request a new one."; exit;
    }
    // Mark as verified
    $upd = $conn->prepare("UPDATE users SET is_verified = 1, verification_code = NULL, code_expiry = NULL WHERE email = ?");
    $upd->bind_param("s", $email);
    $upd->execute();
    ob_clean(); echo "success";
} else {
    ob_clean(); echo "Invalid code. Please check and try again.";
}

$stmt->close();
ob_end_flush();
?>