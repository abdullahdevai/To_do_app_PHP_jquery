<?php
// If the user is already logged in, redirect them to the To-Do List page
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: todolist.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('components/includes/head.php') ?>
</head>

<body>
    <div class="container mt-5 text-center">
        <h1 class="display-4">Welcome to Your To-Do List!</h1>
        <p class="lead">Manage your tasks efficiently with our easy-to-use system.</p>

        <div class="row justify-content-center mt-5">
            <div class="col-4">
                <a href="login.php" class="btn btn-primary btn-lg w-100">Login</a>
            </div>
            <div class="col-4">
                <a href="register.php" class="btn btn-success btn-lg w-100">Register</a>
            </div>
        </div>
    </div>

    <?php include('components/includes/script.php') ?>
</body>

</html>