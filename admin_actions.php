<?php
include 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) { echo "Unauthorized"; exit; }

$action = $_GET['action'] ?? '';
$id = (int)$_GET['id'];

// APPROVE
if ($action == 'approve_user') {
    $stmt = $conn->prepare("UPDATE users SET is_approved = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) echo "success";
}

// REJECT / DELETE USER
if ($action == 'reject_user' || $action == 'delete_user') {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) echo "success";
}

// MODERATION: REMOVE POST
if ($action == 'remove_post') {
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) echo "success";
}

// MODERATION: IGNORE REPORT
if ($action == 'ignore_report') {
    $stmt = $conn->prepare("UPDATE posts SET is_reported = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) echo "success";
}

// SUSPENSION
if ($action == 'suspend_user') {
    $stmt = $conn->prepare("UPDATE users SET is_suspended = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) echo "success";
}

if ($action == 'unsuspend_user') {
    $stmt = $conn->prepare("UPDATE users SET is_suspended = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) echo "success";
}
?>