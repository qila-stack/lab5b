<?php
session_start();

if(!isset($_SESSION['matric'])){
    header("Location: login.php");
}

include 'database.php';

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>

<h2>User List</h2>

<a href="logout.php">Logout</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Access Level</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?php echo $row['matric']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['accessLevel']; ?></td>

    <td>
        <a href="update.php?matric=<?php echo $row['matric']; ?>">
            Update
        </a>

        |

        <a href="delete.php?matric=<?php echo $row['matric']; ?>">
            Delete
        </a>
    </td>
</tr>

<?php
}
?>

</table>

</body>
</html>