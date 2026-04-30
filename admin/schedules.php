<?php $isAdmin=true; require_once '../config.php';
if(!isset($_SESSION['user_id'])||$_SESSION['role']!=='admin'){header('Location: ../login.php');exit;}
$msg='';
if(isset($_POST['action'])){
    $bid=(int)$_POST['bus_id']; $rid=(int)$_POST['route_id'];
    $dd=mysqli_real_escape_string($conn,$_POST['dep_date']);
    $dt=mysqli_real_escape_string($conn,$_POST['dep_time']);
    $at=mysqli_real_escape_string($conn,$_POST['arr_time']);
    $fare=(float)$_POST['fare'];
    $seats=mysqli_fetch_assoc(mysqli_query($conn,"SELECT Total_Seats FROM BUS WHERE Bus_ID=$bid"))['Total_Seats']??40;
    mysqli_query($conn,"INSERT INTO SCHEDULE(Departure_Date,Departure_Time,Arrival_Time,Fare,Available_Seats,Bus_ID,Route_ID)VALUES('$dd','$dt','$at',$fare,$seats,$bid,$rid)");
    $msg="Schedule added.";
}
if(isset($_GET['delete'])){mysqli_query($conn,"DELETE FROM SCHEDULE WHERE Schedule_ID=".(int)$_GET['delete']);$msg="Deleted.";}
$buses=mysqli_query($conn,"SELECT * FROM BUS");
$routes=mysqli_query($conn,"SELECT * FROM ROUTE ORDER BY Source");
$scheds=mysqli_query($conn,"SELECT S.*,B.Bus_Number,R.Source,R.Destination FROM SCHEDULE S JOIN BUS B ON S.Bus_ID=B.Bus_ID JOIN ROUTE R ON S.Route_ID=R.Route_ID ORDER BY S.Departure_Date DESC LIMIT 50");
?>
<?php include '../header.php'; ?>
<div class="admin-layout">
<div class="sidebar"><div class="sidebar-title">Admin Panel</div>
    <a href="dashboard.php">📊 Dashboard</a><a href="buses.php">🚌 Buses</a>
    <a href="routes.php">📍 Routes</a><a href="schedules.php" class="active">📅 Schedules</a>
    <a href="bookings.php">🎫 Bookings</a><a href="users.php">👥 Users</a><a href="../index.php">🏠 View Site</a>
</div>
<div class="admin-content"><h1>📅 Manage Schedules</h1>
    <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <div class="card"><h2>Add Schedule</h2>
        <form method="POST"><div class="form-row">
            <div class="form-group"><label>Bus</label><select name="bus_id" required>
                <?php while($b=mysqli_fetch_assoc($buses)): ?>
                <option value="<?= $b['Bus_ID'] ?>"><?= htmlspecialchars($b['Bus_Number']) ?></option>
                <?php endwhile; ?></select></div>
            <div class="form-group"><label>Route</label><select name="route_id" required>
                <?php while($r=mysqli_fetch_assoc($routes)): ?>
                <option value="<?= $r['Route_ID'] ?>"><?= htmlspecialchars($r['Source']) ?> → <?= htmlspecialchars($r['Destination']) ?></option>
                <?php endwhile; ?></select></div>
            <div class="form-group"><label>Date</label><input type="date" name="dep_date" required></div>
            <div class="form-group"><label>Depart</label><input type="time" name="dep_time" required></div>
            <div class="form-group"><label>Arrive</label><input type="time" name="arr_time" required></div>
            <div class="form-group"><label>Fare (₹)</label><input type="number" name="fare" min="0" step="0.01" required></div>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-top:6px">Add Schedule</button>
        </form>
    </div>
    <div class="card"><h2>Recent Schedules</h2><div style="overflow-x:auto">
        <table class="results-table"><tr><th>ID</th><th>Bus</th><th>Route</th><th>Date</th><th>Depart</th><th>Arrive</th><th>Fare</th><th>Seats</th><th>Del</th></tr>
        <?php while($s=mysqli_fetch_assoc($scheds)): ?>
        <tr><td><?= $s['Schedule_ID'] ?></td><td><?= htmlspecialchars($s['Bus_Number']) ?></td>
            <td><?= htmlspecialchars($s['Source']) ?> → <?= htmlspecialchars($s['Destination']) ?></td>
            <td><?= date('d M Y',strtotime($s['Departure_Date'])) ?></td>
            <td><?= date('h:i A',strtotime($s['Departure_Time'])) ?></td>
            <td><?= date('h:i A',strtotime($s['Arrival_Time'])) ?></td>
            <td>₹<?= number_format($s['Fare'],2) ?></td><td><?= $s['Available_Seats'] ?></td>
            <td><a href="schedules.php?delete=<?= $s['Schedule_ID'] ?>" class="btn btn-danger" style="padding:3px 8px;font-size:.78rem" onclick="return confirm('Delete?')">✕</a></td></tr>
        <?php endwhile; ?>
        </table></div>
    </div>
</div></div>
<footer><p>© 2025 BusGo — Admin</p></footer>
</body></html>
