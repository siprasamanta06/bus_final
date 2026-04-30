<?php $isAdmin=true; require_once '../config.php';
if(!isset($_SESSION['user_id'])||$_SESSION['role']!=='admin'){header('Location: ../login.php');exit;}
$res=mysqli_query($conn,"SELECT BK.*,U.Name,U.Email,S.Departure_Date,B.Bus_Number,R.Source,R.Destination,P.Payment_Method
    FROM BOOKING BK JOIN `USER` U ON BK.User_ID=U.User_ID JOIN SCHEDULE S ON BK.Schedule_ID=S.Schedule_ID
    JOIN BUS B ON S.Bus_ID=B.Bus_ID JOIN ROUTE R ON S.Route_ID=R.Route_ID
    LEFT JOIN PAYMENT P ON BK.Booking_ID=P.Booking_ID ORDER BY BK.Booking_Date DESC");
?>
<?php include '../header.php'; ?>
<div class="admin-layout">
<div class="sidebar"><div class="sidebar-title">Admin Panel</div>
    <a href="dashboard.php">📊 Dashboard</a><a href="buses.php">🚌 Buses</a>
    <a href="routes.php">📍 Routes</a><a href="schedules.php">📅 Schedules</a>
    <a href="bookings.php" class="active">🎫 Bookings</a><a href="users.php">👥 Users</a><a href="../index.php">🏠 View Site</a>
</div>
<div class="admin-content"><h1>🎫 All Bookings</h1>
    <div class="card"><div style="overflow-x:auto">
        <table class="results-table"><tr><th>ID</th><th>Passenger</th><th>Route</th><th>Date</th><th>Bus</th><th>Amount</th><th>Payment</th><th>Status</th></tr>
        <?php while($r=mysqli_fetch_assoc($res)): ?>
        <tr><td>#<?= $r['Booking_ID'] ?></td>
            <td><?= htmlspecialchars($r['Name']) ?><br><small style="color:#888"><?= htmlspecialchars($r['Email']) ?></small></td>
            <td><?= htmlspecialchars($r['Source']) ?> → <?= htmlspecialchars($r['Destination']) ?></td>
            <td><?= date('d M Y',strtotime($r['Departure_Date'])) ?></td>
            <td><?= htmlspecialchars($r['Bus_Number']) ?></td>
            <td>₹<?= number_format($r['Total_Amount'],2) ?></td>
            <td><?= htmlspecialchars($r['Payment_Method']??'—') ?></td>
            <td><span class="badge <?= $r['Status']==='Confirmed'?'badge-green':'badge-red' ?>"><?= $r['Status'] ?></span></td></tr>
        <?php endwhile; ?>
        </table></div>
    </div>
</div></div>
<footer><p>© 2025 BusGo — Admin</p></footer>
</body></html>
