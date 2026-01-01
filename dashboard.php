<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: <?= $theme === 'dark' ? '#000' : '#f4f6f8' ?>;
            color: <?= $theme === 'dark' ? '#fff' : '#000' ?>;
        }
    </style>
</head>
<body>

<div class="nav">
    <a href="dashboard.php">Dashboard</a>
    <a href="preference.php">Preference</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Welcome to Student Grade Portal</h2>
</div>

</body>
</html>
