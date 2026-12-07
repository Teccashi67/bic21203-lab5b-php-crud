<?php
session_start();
if (isset($_SESSION['matric'])) {
    header("Location: read.php");
} else {
    header("Location: login.php");
}
exit();
?>
