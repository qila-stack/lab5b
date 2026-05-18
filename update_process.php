<?php
include 'database.php';

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = $_POST['password'];
$accessLevel = $_POST['accessLevel'];

$sql = "UPDATE users SET
name='$name',
password='$password',
accessLevel='$accessLevel'
WHERE matric='$matric'";

if(mysqli_query($conn, $sql)){
    header("Location: home.php");
} else {
    echo "Error updating record";
}
?>