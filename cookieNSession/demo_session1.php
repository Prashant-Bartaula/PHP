<?php
// Start the session
//A session is a way to store information (in variables) to be used across multiple pages.

// Unlike a cookie, the information is not stored on the users computer. Session variable is stored in a  global variable named $_SESSION.
session_start();
?>
<!DOCTYPE html>
<html>
<body>

<?php
// Set session variables
$_SESSION["favcolor"] = "green";
$_SESSION["favanimal"] = "cat";
echo "Session variables are set.";
?>

</body>
</html>