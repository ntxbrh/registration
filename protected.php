<?php
// protected.php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="auth-wrapper">
        <h1>Hello, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></h1>
        <p>You are logged in via: <?= htmlspecialchars($_SESSION['provider'] ?? 'local') ?></p>
        <p><a href="logout.php">Log out</a></p>
    </div>
</body>

</html>