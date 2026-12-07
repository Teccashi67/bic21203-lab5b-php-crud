<?php
include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $result = $user->createUser($_POST['matric'], $_POST['name'], $_POST['password'], $_POST['role']);

    $db->close();
} else {
    header("Location: register_form.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php if ($result === true) { ?>
            <h2>Registration Successful</h2>
            <p>User account has been created. You can now <a href="login.php">login</a> or <a href="register_form.php">register another user</a>.</p>
        <?php } else { ?>
            <h2>Registration Failed</h2>
            <p class="error-msg"><?php echo htmlspecialchars($result); ?></p>
            <p><a href="register_form.php">Go back to registration</a></p>
        <?php } ?>
    </div>
</body>
</html>
