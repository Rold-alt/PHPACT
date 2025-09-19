<?php
session_start();

// Get form data
$email = $_POST['email'];
$password = $_POST['password'];
$email = $_GET['email'];

// Store in SESSION
$_SESSION['email'] = $email;
$_SESSION['password'] = $password;

// Store in COOKIES (valid 1 hour)
setcookie("email", $email, time() + 3600, "/");

// Redirect to display page
header("Location: profile.php");
exit();
?>
