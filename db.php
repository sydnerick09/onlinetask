<?php

$host = "localhost";         // [PUT YOUR DATABASE HOST HERE]
$user = "root";              // [PUT YOUR DATABASE USERNAME HERE]
$pass = "";                  // [PUT YOUR DATABASE PASSWORD HERE]
$db   = "online_tasks";      // [PUT YOUR DATABASE NAME HERE]

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Database connection failed");
}

?>