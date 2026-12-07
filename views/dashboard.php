<?php 
session_start(); 
if (!isset($_SESSION['username'])) {
	header("Location: ../controllers/LoginIndexController.php");
	exit(); // die()
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dashboard</title>
</head>
<body>

	<h1>Hi, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : "Unknown User"; ?></h1>

	<a href="../controllers/LogoutController.php">Logout</a>

</body>
</html>