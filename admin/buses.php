<?php $isAdmin=true; require_once '../config.php';
if(!isset($_SESSION['user_id'])||$_SESSION['role']!=='admin'){header('Location: ../login.php');exit;}
$msg='';
if(isset($_POST['action'])&&$_POST['action']==='add'){
    $n=mysqli_real_escape_string($conn,trim($_POST['bus_number']));
    $t=mysqli_real_escape_string($conn,$_POST['bus_type']);
    $s=(int)$_POST['total_seats'];
    if($n){mysqli_query($conn,"INSERT INTO BUS(Bus_Number,Bus_Type,Total_Seats)VALUES('$n','$t',$s)");$msg="Bus added.";}
}
if(isset($_GET['delete'])){mysqli_query($conn,"DELETE FROM BUS WHERE Bus_ID=".(int)$_GET['delete']);$msg="Bus deleted.";}
$buses=mysqli_query($conn,"SELECT * FROM BUS ORDER BY Bus_ID DESC");
?>
<?php include '../header.php'; ?>
<div class="admin-layout">
<div class="sidebar"><div class="sidebar-title">Admin Panel</div>
    <a href="dashboard.php">📊 Dashboard</a><a href="buses.php" class="active">🚌 Buses</a>
    <a href="routes.php">📍 Routes</a><a href="schedules.php">📅 Schedules</a>
    <a href="bookings.php">🎫 Bookings</a><a href="users.php">👥 Users</a><a href="../index.php">🏠 View Site</a>
</div>
<div class="admin-content"><h1>🚌 Manage Buses</h1>
    <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <div class="card"><h2>Add Bus</h2>
        <form method="POST"><input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group"><label>Bus Number</label><input type="text" name="bus_number" placeholder="e.g. OD-01-AB-1234" required></div>
            <div class="form-group"><label>Type</label><select name="bus_type"><option>AC Seater</option><option>Non-AC Seater</option><option>AC Sleeper</option><option>Non-AC Sleeper</option></select></div>
            <div class="form-group"><label>Seats</label><input type="number" name="total_seats" value="40" min="1"></div>
            <div class="form-group" style="justify-content:flex-end;padding-top:20px"><button type="submit" class="btn btn-primary">Add</button></div>
        </div></form>
    </div>
    <div class="card"><h2>All Buses</h2>
        <table class="results-table"><tr><th>ID</th><th>Number</th><th>Type</th><th>Seats</th><th>Action</th></tr>
        <?php while($b=mysqli_fetch_assoc($buses)): ?>
        <tr><td><?= $b['Bus_ID'] ?></td><td><?= htmlspecialchars($b['Bus_Number']) ?></td>
            <td><span class="badge badge-blue"><?= $b['Bus_Type'] ?></span></td><td><?= $b['Total_Seats'] ?></td>
            <td><a href="buses.php?delete=<?= $b['Bus_ID'] ?>" class="btn btn-danger" style="padding:4px 10px;font-size:.8rem" onclick="return confirm('Delete?')">Delete</a></td></tr>
        <?php endwhile; ?>
        </table>
    </div>
</div></div>
<footer><p>© 2025 BusGo — Admin</p></footer>
</body></html>
