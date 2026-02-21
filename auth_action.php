<?php
ob_start();
session_start();
include 'db.php';

// PHPMailer
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$action = $_GET['action'] ?? '';

/* ============================================================
   MAILER FUNCTION — sends OTP via Gmail SMTP
   ============================================================ */
function sendDCSA_OTP($to, $otp, $subject = "DCSA Social – Verification Code") {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'pablo20050320@gmail.com'; // ← Change to your Gmail
        $mail->Password   = 'wpombcjjthsqbbzb';        // ← App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true
            ]
        ];

        $mail->setFrom('pablo20050320@gmail.com', 'DCSA Social Media');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = "
        <div style='font-family:Segoe UI,Helvetica,Arial,sans-serif;max-width:480px;margin:0 auto;'>
            <div style='background:#1877f2;padding:24px 32px;border-radius:8px 8px 0 0;text-align:center;'>
                <h2 style='color:#fff;font-size:22px;margin:0;font-weight:800;letter-spacing:-0.5px;'>DCSA Social</h2>
                <p style='color:rgba(255,255,255,.8);font-size:14px;margin:4px 0 0;'>Department of Computer Science & Applications</p>
            </div>
            <div style='background:#fff;padding:32px;border-radius:0 0 8px 8px;border:1px solid #dddfe2;border-top:none;'>
                <p style='font-size:16px;color:#1c1e21;margin:0 0 16px;'>Hello Scholar,</p>
                <p style='font-size:15px;color:#606770;margin:0 0 24px;'>Use the code below for your verification request. This code is valid for <strong>10 minutes only</strong>.</p>
                <div style='background:#f0f2f5;border-radius:8px;padding:20px;text-align:center;margin-bottom:24px;'>
                    <span style='font-size:44px;font-weight:900;color:#1877f2;letter-spacing:12px;'>{$otp}</span>
                </div>
                <p style='font-size:13px;color:#bcc0c4;margin:0;'>If you did not request this, please ignore this email.</p>
            </div>
        </div>";

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}

/* ============================================================
   REGISTER
   ============================================================ */
if ($action === 'register') {
    $s_no  = trim($_POST['student_no'] ?? '');
    $user  = trim($_POST['username']   ?? '');
    $email = trim($_POST['email']      ?? '');
    $role  = $_POST['role']            ?? 'student';
    $pass  = $_POST['password']        ?? '';

    // Validate Gmail
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with(strtolower($email), '@gmail.com')) {
        ob_clean(); echo "Error: Please use a valid @gmail.com address."; exit;
    }

    // Validate role
    if (!in_array($role, ['student', 'faculty'])) {
        ob_clean(); echo "Error: Invalid role selected."; exit;
    }

    // Validate password length
    if (strlen($pass) < 6) {
        ob_clean(); echo "Error: Password must be at least 6 characters."; exit;
    }

    // Check duplicate student number
    if (!empty($s_no)) {
        $ck = $conn->prepare("SELECT id FROM users WHERE student_no = ?");
        $ck->bind_param("s", $s_no); $ck->execute();
        if ($ck->get_result()->num_rows > 0) {
            ob_clean(); echo "Error: That Student ID is already registered."; exit;
        }
    }

    // Check duplicate email
    $ck2 = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $ck2->bind_param("s", $email); $ck2->execute();
    if ($ck2->get_result()->num_rows > 0) {
        ob_clean(); echo "Error: This email already has an account."; exit;
    }

    $hash   = password_hash($pass, PASSWORD_DEFAULT);
    $otp    = rand(100000, 999999);
    $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    $ins = $conn->prepare(
        "INSERT INTO users (student_no, username, email, password, role, verification_code, code_expiry, is_verified, is_approved)
         VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0)"
    );
    $ins->bind_param("sssssss", $s_no, $user, $email, $hash, $role, $otp, $expiry);

    if ($ins->execute()) {
        if (sendDCSA_OTP($email, $otp)) {
            ob_clean(); echo "success";
        } else {
            ob_clean(); echo "Error: Email could not be sent. Check Gmail app password.";
        }
    } else {
        ob_clean(); echo "Error: " . $conn->error;
    }
    $ins->close(); exit;
}

/* ============================================================
   LOGIN
   ============================================================ */
if ($action === 'login') {
    $email = trim($_POST['email']    ?? '');
    $pass  = trim($_POST['password'] ?? '');

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role != 'admin' LIMIT 1");
    $stmt->bind_param("s", $email); $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();

    if ($u && password_verify($pass, $u['password'])) {
        if (!$u['is_verified']) {
            ob_clean(); echo "not_verified";
        } elseif (!$u['is_approved']) {
            ob_clean(); echo "Error: Your account is pending admin approval.";
        } elseif ($u['is_suspended']) {
            ob_clean(); echo "Error: Your account has been suspended. Contact admin.";
        } else {
            $_SESSION['user_id']  = $u['id'];
            $_SESSION['role']     = $u['role'];
            $_SESSION['username'] = $u['username'];
            ob_clean(); echo "success|" . $u['role'];
        }
    } else {
        ob_clean(); echo "Error: Invalid email or password.";
    }
    $stmt->close(); exit;
}

/* ============================================================
   FORGOT PASSWORD
   ============================================================ */
if ($action === 'forgot') {
    $email = trim($_POST['email'] ?? '');

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email); $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        ob_clean(); echo "Error: This email is not registered in DCSA Social."; exit;
    }

    $otp    = rand(100000, 999999);
    $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    $upd = $conn->prepare("UPDATE users SET verification_code = ?, code_expiry = ? WHERE email = ?");
    $upd->bind_param("sss", $otp, $expiry, $email);
    $upd->execute();

    if (sendDCSA_OTP($email, $otp, "DCSA Social – Password Reset Code")) {
        ob_clean(); echo "success";
    } else {
        ob_clean(); echo "Error: Failed to send email. Please try again.";
    }
    $stmt->close(); exit;
}

/* ============================================================
   ADMIN LOGIN
   ============================================================ */
if ($action === 'admin_login') {
    $email = trim($_POST['email']    ?? '');
    $pass  = trim($_POST['password'] ?? '');

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
    $stmt->bind_param("s", $email); $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();

    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['admin_id'] = $u['id'];
        $_SESSION['role']     = 'admin';
        $_SESSION['username'] = $u['username'];
        ob_clean(); echo "success";
    } else {
        ob_clean(); echo "Error: Access denied. Invalid credentials.";
    }
    $stmt->close(); exit;
}

ob_end_flush();
?>