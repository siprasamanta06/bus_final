<?php if (session_status() === PHP_SESSION_NONE) session_start();
$page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BusGo – Online Bus Reservation</title>
<link rel="stylesheet" href="<?= strpos($page,'admin')!==false || isset($isAdmin) ? '../' : '' ?>css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-brand">🚌 BusGo</div>
    <ul class="nav-links">
        <li><a href="<?= isset($isAdmin)?'../':'' ?>index.php">Home</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="<?= isset($isAdmin)?'../':'' ?>my_bookings.php">My Bookings</a></li>
            <?php if ($_SESSION['role']==='admin'): ?>
            <li><a href="<?= isset($isAdmin)?'':'admin/' ?>dashboard.php">Admin</a></li>
            <?php endif; ?>
            <li><a href="<?= isset($isAdmin)?'../':'' ?>logout.php" class="btn-nav">Logout (<?= htmlspecialchars($_SESSION['name']) ?>)</a></li>
        <?php else: ?>
            <li><a href="<?= isset($isAdmin)?'../':'' ?>login.php">Login</a></li>
            <li><a href="<?= isset($isAdmin)?'../':'' ?>register.php" class="btn-nav">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>
