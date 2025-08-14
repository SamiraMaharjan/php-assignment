<?php
session_start(); // Resume session

if (isset($_SESSION['username']) && isset($_SESSION['email'])) {
    echo "Welcome back, " . htmlspecialchars($_SESSION['username']) . "!<br>";
    echo "Your email is: " . htmlspecialchars($_SESSION['email']) . "<br>";
} else {
    echo "No session data found.<br>";
}

echo '<a href="destroy_session.php">Logout (Destroy Session)</a>';
?>
