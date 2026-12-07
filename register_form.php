<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Registration Page</h2>
        <form action="insert.php" method="post">
            <label for="matric">Matric:</label>
            <input type="text" name="matric" id="matric" maxlength="10" required><br>

            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required><br>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br>

            <label for="role">Role:</label>
            <select name="role" id="role" required>
                <option value="">Please select</option>
                <option value="lecturer">Lecturer</option>
                <option value="student">Student</option>
            </select><br>

            <input type="submit" name="submit" value="Submit">
        </form>
        <p>Already have an account? <a href="login.php">Login</a> here.</p>
    </div>
</body>
</html>
