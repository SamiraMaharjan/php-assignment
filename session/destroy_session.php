<?php
session_start(); // Resume session

// Unset all session variables
$_SESSION = array();

// Destroy the session cookie (optional but recommended)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

echo "Session destroyed. You have been logged out.<br>";
echo '<a href="store_session.php">Start Session Again</a>';
?>
