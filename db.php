<?php
$conn = new mysqli("localhost", "root", "", "social_media_clone");
if ($conn->connect_error) die("Connection Failed");
date_default_timezone_set('Asia/Manila');
?>