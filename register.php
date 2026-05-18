<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>User Registration</h2>

<form action="register_process.php" method="POST">

    Matric:<br>
    <input type="text" name="matric" required><br><br>

    Name:<br>
    <input type="text" name="name" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    Access Level:<br>
    <select name="accessLevel">
        <option value="Admin">Admin</option>
        <option value="User">User</option>
    </select><br><br>

    <input type="submit" value="Register">

</form>

<br>
<a href="login.php">Login Here</a>

</body>
</html>