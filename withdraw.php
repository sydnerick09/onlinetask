<?php
session_start();

if(!isset($_SESSION['username'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Withdraw</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
<a href="dashboard.php">Home</a>
<a href="help.php">Help</a>
<a href="withdraw.php">Withdraw</a>
</div>

<div class="content">

<h2>Withdraw Funds</h2>

<form method="POST">

<input type="text" placeholder="Amount">

<input type="text" placeholder="Phone Number">

<button>Withdraw</button>

</form>

<!-- [CONNECT PAYMENT API HERE e.g. M-Pesa or PayPal] -->

</div>

</body>
</html>