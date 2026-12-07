<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login Form</title>
</head>
<body>

	<form action="../controllers/LoginController.php" method="post" novalidate>
		Username: <input type="text" name="username" value="<?php echo isset($_SESSION['oldUsername']) ? $_SESSION['oldUsername'] : ''; ?>">
		<?php echo isset($_SESSION['usernameErrMsg']) ? $_SESSION['usernameErrMsg'] : ""; ?>
		Password: <input type="password" name="password">
		<?php echo isset($_SESSION['passwordErrMsg']) ? $_SESSION['passwordErrMsg'] : ""; ?>
		<input type="submit" value="Login">
		<?php
			echo isset($_SESSION['globalErrMsg']) ? $_SESSION['globalErrMsg'] : "";
		?>
	</form>

</body>
</html>