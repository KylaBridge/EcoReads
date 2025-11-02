<?php
session_start();
header('Content-Type: application/json');

// Define session timeout duration
$session_timeout = 30;

// Check if session exists and is valid
if (!isset($_SESSION['username']) || (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $session_timeout)) {
    session_unset();
    session_destroy();
    echo json_encode(['active' => false]);
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();
echo json_encode(['active' => true]);
exit;
?>
