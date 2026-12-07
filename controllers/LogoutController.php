<?php 
session_start();
session_destroy();

header("Location: LoginIndexController.php");
?>