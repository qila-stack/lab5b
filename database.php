<?php
$conn = mysqli_connect("localhost", "root", "", "lab_5b");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>