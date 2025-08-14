<?php
// To delete a cookie, set its expiration time to past
setcookie("username", "", time() - 3600, "/");
setcookie("email", "", time() - 3600, "/");

echo "Cookies have been deleted.<br>";
echo '<a href="get_cookie.php">Check Cookies</a>';
?>
