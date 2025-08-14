<?php
session_start(); // Start the session or resume existing

// Store data in session variables
$_SESSION['username'] = 'David Smith';
$_SESSION['email'] = 'smithdavid34@gmail.com';

echo "Session data has been stored.<br>";
echo "Username: " . $_SESSION['username'] . "<br>";
echo "Email: " . $_SESSION['email'] . "<br>";

echo '<a href="retrieve_session.php">Go to retrieve session data</a>';
?>
