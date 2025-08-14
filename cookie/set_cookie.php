<?php
// Set cookies (expires in 1 hour)
setcookie("username", "Jack Torr", time() + 3600, "/");  // "/" means available across the whole domain
setcookie("email", "jack98@gmail.com", time() + 3600, "/");

echo "Cookies have been set.<br>";
echo '<a href="get_cookie.php">Go to retrieve cookies</a>';
?>
