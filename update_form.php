<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['matric'])) {
    $matric = $_GET['matric'];

    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $userDetails = $user->getUser($matric);
    $db->close();

    if (!$userDetails) {
        header("Location: read.php");
        exit();
    }
} else {
    header("Location: read.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Update User</h2>
        <form action="update.php" method="post">
            <label for="matric">Matric</label>
            <input type="text" id="matric" name="matric" value="<?php echo htmlspecialchars($userDetails['matric']); ?>" readonly><br>

            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($userDetails['name']); ?>" required><br>

            <label for="role">Access Level</label>
            <select name="role" id="role" required>
                <option value="lecturer" <?php if ($userDetails['role'] == 'lecturer') echo "selected"; ?>>lecturer</option>
                <option value="student" <?php if ($userDetails['role'] == 'student') echo "selected"; ?>>student</option>
            </select><br>

            <input type="submit" value="Update">
            <a href="read.php" class="cancel-link">Cancel</a>
        </form>
    </div>
</body>
</html>
