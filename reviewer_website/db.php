<?php
$servername = "sql102.infinityfree.com"; // use your actual MySQL Hostname
$username = "if0_40191049"; // your InfinityFree MySQL username
$password = "jomcodes1213"; // your MySQL password
$dbname = "if0_40191049_reviwer_db"; // your full database name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
    