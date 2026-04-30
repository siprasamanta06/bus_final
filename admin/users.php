<?php $isAdmin=true; require_once '../config.php';
if(!isset($_SESSION['user_id'])||$_SESSION['role']!=='admin'){header('Location: ../login.php');exit;}
$users=mysqli_query($conn,"SELECT U.*,COUNT(B.Booking_ID) AS bk FROM `USER` U LEFT JOIN BOOKING B ON U.User_ID=B.User_ID GROUP BY U.User_ID ORDER BY U.Created_At DESC");
?>
<?php include '../header.php'; ?>
<div class="admin-layout">
<div class="sidebar"><div class="sidebar-title">Admin Panel</div>
    <a href="dashboard.php">📊 Dashboard</a><a href="buses.php">🚌 Buses</a>
    <a href="routes.php">📍 Routes</a><a href="schedules.php">📅 Schedules</a>
    <a href="bookings.php">🎫 Bookings</a><a href="users.php" class="active">👥 Users</a><a href="../index.php">🏠 View Site</a>
</div>
<div class="admin-content"><h1>👥 All Users</h1>
    <div class="card">
        <table class="results-table"><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Bookings</th><th>Joined</th></tr>
        <?php while($u=mysqli_fetch_assoc($users)): ?>
        <tr><td><?= $u['User_ID'] ?></td><td><?= htmlspecialchars($u['Name']) ?></td>
            <td><?= htmlspecialchars($u['Email']) ?></td>
            <td><span class="badge <?= $u['Role']==='admin'?'badge-red':'badge-green' ?>"><?= ucfirst($u['Role']) ?></span></td>
            <td><?= $u['bk'] ?></td><td><?= date('d M Y',strtotime($u['Created_At'])) ?></td></tr>
        <?php endwhile; ?>
        </table>
    </div>
</div></div>
<footer><p>© 2025 BusGo — Admin</p></footer>
</body></html>
