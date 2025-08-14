<?php
if (isset($_COOKIE['username']) && isset($_COOKIE['email'])) {
    echo "Welcome back, " . htmlspecialchars($_COOKIE['username']) . "!<br>";
    echo "Your email is: " . htmlspecialchars($_COOKIE['email']) . "<br>";
} else {
    echo "Cookies are not set or have expired.<br>";
}

echo '<a href="delete_cookie.php">Delete Cookies</a>';
?>
