<?php

$servername = "localhost";


$username = "root";
$password = "";
$dbname = "tbearn";
// $username = "eranzone_xxws";
// $password = "eranzone_xxws";
// $dbname = "eranzone_xxws";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
$sys_set = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM system_set WHERE id = 1"));
$logo_link = substr($sys_set['logo'], 3);

function generateRandomText($length = 10) {
  $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
  $randomString = '';

  // Generate random string
  for ($i = 0; $i < $length; $i++) {
      $randomString .= $characters[rand(0, strlen($characters) - 1)];
  }

  return $randomString;
}
?>