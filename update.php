<?php
session_start();

if(!isset($_SESSION['matric'])){
    header("Location: login.php");
}

include 'database.php';

$matric = $_GET['matric'];

$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

<h2>Update User</h2>

<form action="update_process.php" method="POST">

    <input type="hidden" name="matric"
    value="<?php echo $row['matric']; ?>">

    Name:<br>
    <input type="text" name="name"
    value="<?php echo $row['name']; ?>"><br><br>

    Password:<br>
    <input type="text" name="password"
    value="<?php echo $row['password']; ?>"><br><br>

    Access Level:<br>

    <select name="accessLevel">

        <option value="Admin">Admin</option>
        <option value="User">User</option>

    </select>

    <br><br>

    <input type="submit" value="Update">

</form>

</body>
</html>