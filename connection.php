<?php
$servername = "localhost";
$username = "root";
$password = "";    // leave empty since your root has no password
$dbname = "edoc";

$conn = mysqli_connect($servername, $username, $password, $dbname, 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
