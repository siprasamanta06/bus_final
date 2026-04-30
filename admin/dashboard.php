<?php $isAdmin=true; require_once '../config.php';
if(!isset($_SESSION['user_id'])||$_SESSION['role']!=='admin'){header('Location: ../login.php');exit;}
$tb=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM BOOKING"))['c'];
$tu=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM `USER` WHERE Role='customer'"))['c'];
$tr=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(Amount),0) r FROM PAYMENT"))['r'];
$tc=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM BOOKING WHERE Status='Cancelled'"))['c'];
$recent=mysqli_query($conn,"SELECT BK.Booking_ID,U.Name,R.Source,R.Destination,BK.Total_Amount,BK.Status,BK.Booking_Date
    FROM BOOKING BK JOIN `USER` U ON BK.User_ID=U.User_ID JOIN SCHEDULE S ON BK.Schedule_ID=S.Schedule_ID
    JOIN ROUTE R ON S.Route_ID=R.Route_ID ORDER BY BK.Booking_Date DESC LIMIT 10");
?>
<?php include '../header.php'; ?>
<div class="admin-layout">
<div class="sidebar">
    <div class="sidebar-title">Admin Panel</div>
    <a href="dashboard.php" class="active">📊 Dashboard</a>
    <a href="buses.php">🚌 Buses</a>
    <a href="routes.php">📍 Routes</a>
    <a href="schedules.php">📅 Schedules</a>
    <a href="bookings.php">🎫 Bookings</a>
    <a href="users.php">👥 Users</a>
    <a href="../index.php">🏠 View Site</a>
</div>
<div class="admin-content">
    <h1>📊 Dashboard</h1>
    <div class="stats-row">
        <div class="stat-card stat-blue"><div class="stat-num"><?= $tb ?></div><div class="stat-label">Total Bookings</div></div>
        <div class="stat-card stat-green"><div class="stat-num">₹<?= number_format($tr,0) ?></div><div class="stat-label">Revenue</div></div>
        <div class="stat-card stat-orange"><div class="stat-num"><?= $tu ?></div><div class="stat-label">Users</div></div>
        <div class="stat-card stat-red"><div class="stat-num"><?= $tc ?></div><div class="stat-label">Cancellations</div></div>
    </div>
    <div class="card"><h2>Recent Bookings</h2>
        <table class="results-table">
            <tr><th>ID</th><th>Passenger</th><th>Route</th><th>Amount</th><th>Status</th><th>Date</th></tr>
            <?php while($r=mysqli_fetch_assoc($recent)): ?>
            <tr><td>#<?= $r['Booking_ID'] ?></td><td><?= htmlspecialchars($r['Name']) ?></td>
                <td><?= htmlspecialchars($r['Source']) ?> → <?= htmlspecialchars($r['Destination']) ?></td>
                <td>₹<?= number_format($r['Total_Amount'],2) ?></td>
                <td><span class="badge <?= $r['Status']==='Confirmed'?'badge-green':'badge-red' ?>"><?= $r['Status'] ?></span></td>
                <td><?= date('d M Y',strtotime($r['Booking_Date'])) ?></td></tr>
            <?php endwhile; ?>
        </table>
    </div>
</div></div>
<footer><p>© 2025 BusGo — Admin Panel</p></footer>
</body></html>
