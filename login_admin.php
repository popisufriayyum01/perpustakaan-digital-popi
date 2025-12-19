<?php
Ob_start();
Session_start();
Ob_end_clean();

$username = $_POST["username"];
$password = $_POST["password"];

If ($username == "admin" AND $password == "admin") {
    $_SESSION["username"] = $username;
    Header("location:home.php");
} else {
    Header("location:login.php?login_error");
}
?>
