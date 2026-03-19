<?php
session_start();

if(!isset($_SESSION['username'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">

<h2 style="color:white;text-align:center;">Online Tasks</h2>

<a href="dashboard.php">Home</a>
<a href="help.php">Help</a>
<a href="withdraw.php">Withdraw</a>
<a href="logout.php">Logout</a>

</div>

<div class="content">

<h1>Welcome <?php echo $_SESSION['username']; ?></h1>

<p>Your account dashboard is active.</p>

<!-- [ADD TASKS / BALANCE / USER DETAILS HERE] -->

</div>

</body>
</html>