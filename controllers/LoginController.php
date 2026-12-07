<?php 

require "../models/User.php";

session_start();
$_SESSION['usernameErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$username = htmlspecialchars($_POST['username']);
	$password = htmlspecialchars($_POST['password']);

	$_SESSION['oldUsername'] = $username;

	if (empty($username) or empty($password)) {
		if (empty($username)) {
			$_SESSION['usernameErrMsg'] = "Please fill up the username properly";
		}
		if (empty($password)) {
			$_SESSION['passwordErrMsg'] = "Please fill the password properly";
		}
		header("Location: LoginIndexController.php");
	}
	else {
		$isValidUser = creadentialsMatch($username, $password);
		if ($isValidUser) {
			$_SESSION['username'] = $username;
			header("Location: ../views/dashboard.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Username or password does not match";
			header("Location: LoginIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: LoginIndexController.php");
}
?>