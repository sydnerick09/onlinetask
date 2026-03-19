<?php
session_start();

if(!isset($_SESSION['username'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Help</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
<a href="dashboard.php">Home</a>
<a href="help.php">Help</a>
<a href="withdraw.php">Withdraw</a>
</div>

<div class="content">

<h2>Help Center</h2>

<p>[PUT YOUR SUPPORT MESSAGE HERE]</p>

</div>

</body>
</html>