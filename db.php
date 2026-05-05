<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "nishon_admin";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Baza bilan aloqa uzildi: " . $conn->connect_error);
}
?>