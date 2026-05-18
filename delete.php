<?php
session_start();

if(!isset($_SESSION['matric'])){
    header("Location: login.php");
}

include 'database.php';

$matric = $_GET['matric'];

$sql = "DELETE FROM users
WHERE matric='$matric'";

if(mysqli_query($conn, $sql)){
    header("Location: home.php");
} else {
    echo "Error deleting record";
}
?>