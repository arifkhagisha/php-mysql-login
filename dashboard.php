<?php
session_start();
require_once __DIR__ . '/includes/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container dashboard">
    <h1>Dashboard</h1>
    <p class="welcome">Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</p>
    <p class="welcome">You are now logged in.</p>
    <a href="logout.php"><button class="btn btn-danger">Logout</button></a>
</div>
</body>
</html>
