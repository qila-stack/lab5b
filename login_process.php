<?php
session_start();
include 'database.php';

$matric = $_POST['matric'];
$password = $_POST['password'];

$sql = "SELECT * FROM users
WHERE matric='$matric'
AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $_SESSION['matric'] = $matric;

    header("Location: home.php");

} else {

    echo "Invalid matric or password!";
    echo "<br><a href='login.php'>Try Again</a>";

}
?>