<?php $isAdmin=true; require_once '../config.php';
if(!isset($_SESSION['user_id'])||$_SESSION['role']!=='admin'){header('Location: ../login.php');exit;}
$msg='';
if(isset($_POST['action'])){
    $s=mysqli_real_escape_string($conn,trim($_POST['source']));
    $d=mysqli_real_escape_string($conn,trim($_POST['destination']));
    $dist=(float)$_POST['distance'];
    if($s&&$d){mysqli_query($conn,"INSERT INTO ROUTE(Source,Destination,Distance)VALUES('$s','$d',$dist)");$msg="Route added.";}
}
if(isset($_GET['delete'])){mysqli_query($conn,"DELETE FROM ROUTE WHERE Route_ID=".(int)$_GET['delete']);$msg="Route deleted.";}
$routes=mysqli_query($conn,"SELECT * FROM ROUTE ORDER BY Source");
?>
<?php include '../header.php'; ?>
<div class="admin-layout">
<div class="sidebar"><div class="sidebar-title">Admin Panel</div>
    <a href="dashboard.php">📊 Dashboard</a><a href="buses.php">🚌 Buses</a>
    <a href="routes.php" class="active">📍 Routes</a><a href="schedules.php">📅 Schedules</a>
    <a href="bookings.php">🎫 Bookings</a><a href="users.php">👥 Users</a><a href="../index.php">🏠 View Site</a>
</div>
<div class="admin-content"><h1>📍 Manage Routes</h1>
    <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <div class="card"><h2>Add Route</h2>
        <form method="POST"><div class="form-row">
            <div class="form-group"><label>Source City</label><input type="text" name="source" required placeholder="e.g. Bhubaneswar"></div>
            <div class="form-group"><label>Destination City</label><input type="text" name="destination" required placeholder="e.g. Kolkata"></div>
            <div class="form-group"><label>Distance (km)</label><input type="number" name="distance" required min="1"></div>
            <div class="form-group" style="justify-content:flex-end;padding-top:20px"><button type="submit" class="btn btn-primary">Add</button></div>
        </div></form>
    </div>
    <div class="card"><h2>All Routes</h2>
        <table class="results-table"><tr><th>ID</th><th>From</th><th>To</th><th>Distance</th><th>Action</th></tr>
        <?php while($r=mysqli_fetch_assoc($routes)): ?>
        <tr><td><?= $r['Route_ID'] ?></td><td><?= htmlspecialchars($r['Source']) ?></td>
            <td><?= htmlspecialchars($r['Destination']) ?></td><td><?= $r['Distance'] ?> km</td>
            <td><a href="routes.php?delete=<?= $r['Route_ID'] ?>" class="btn btn-danger" style="padding:4px 10px;font-size:.8rem" onclick="return confirm('Delete?')">Delete</a></td></tr>
        <?php endwhile; ?>
        </table>
    </div>
</div></div>
<footer><p>© 2025 BusGo — Admin</p></footer>
</body></html>
