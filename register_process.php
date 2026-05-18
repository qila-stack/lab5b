<?php
include 'database.php';

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = $_POST['password'];
$accessLevel = $_POST['accessLevel'];

$sql = "INSERT INTO users VALUES
('$matric', '$name', '$password', '$accessLevel')";

if(mysqli_query($conn, $sql)){
    echo "Registration successful!";
    echo "<br><a href='login.php'>Login Now</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>