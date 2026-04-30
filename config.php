<?php
// ── Change password to your MySQL root password if needed ──
$conn = mysqli_connect('127.0.0.1', 'root', '', 'bus_reservation', 3307);

if (!$conn) {
    die("<h2 style='color:red;font-family:Arial;text-align:center;margin-top:80px'>
        ❌ Database Error: " . mysqli_connect_error() . "<br><br>
        <small>Check that MySQL is running in XAMPP on port 3307</small>
    </h2>");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
