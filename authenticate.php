<?php
session_start();
include 'Database.php';
include 'User.php';

$error = "";

if (isset($_POST['submit']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    if (!empty($matric) && !empty($password)) {
        $user = new User($db);
        $userDetails = $user->getUser($matric);

        if ($userDetails && password_verify($password, $userDetails['password'])) {
            $_SESSION['matric'] = $userDetails['matric'];
            $_SESSION['name'] = $userDetails['name'];
            $_SESSION['role'] = $userDetails['role'];

            $db->close();
            header("Location: read.php");
            exit();
        } else {
            $error = 'Invalid username or password, try <a href="login.php">login</a> again.';
        }
    } else {
        $error = 'Please fill in all required fields. Try <a href="login.php">login</a> again.';
    }

    $db->close();
} else {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Failed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <p class="error-msg"><?php echo $error; ?></p>
    </div>
</body>
</html>
