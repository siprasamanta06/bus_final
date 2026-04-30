<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['user_id'];
$msg = '';

if (isset($_GET['cancel'])) {
    $bid=(int)$_GET['cancel'];
    $ck=mysqli_query($conn,"SELECT * FROM BOOKING WHERE Booking_ID=$bid AND User_ID=$uid AND Status='Confirmed'");
    if (mysqli_num_rows($ck)>0) {
        $br=mysqli_fetch_assoc($ck);
        $pc=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM PASSENGER WHERE Booking_ID=$bid"))['c'];
        mysqli_query($conn,"UPDATE BOOKING SET Status='Cancelled' WHERE Booking_ID=$bid");
        mysqli_query($conn,"UPDATE SCHEDULE SET Available_Seats=Available_Seats+$pc WHERE Schedule_ID={$br['Schedule_ID']}");
        $msg="Booking #$bid cancelled successfully.";
    }
}

$res=mysqli_query($conn,"SELECT BK.*,S.Departure_Date,S.Departure_Time,B.Bus_Number,R.Source,R.Destination,P.Payment_Method
    FROM BOOKING BK
    JOIN SCHEDULE S ON BK.Schedule_ID=S.Schedule_ID
    JOIN BUS B ON S.Bus_ID=B.Bus_ID
    JOIN ROUTE R ON S.Route_ID=R.Route_ID
    LEFT JOIN PAYMENT P ON BK.Booking_ID=P.Booking_ID
    WHERE BK.User_ID=$uid ORDER BY BK.Booking_Date DESC");
$bookings=[];
while($r=mysqli_fetch_assoc($res)) $bookings[]=$r;
?>
<?php include 'header.php'; ?>
<div class="container">
<div class="card">
    <h2>🎫 My Bookings</h2>
    <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <?php if(empty($bookings)): ?>
        <div class="alert alert-info">No bookings yet. <a href="index.php">Search for buses</a></div>
    <?php else: ?>
    <div style="overflow-x:auto">
    <table class="results-table">
        <tr><th>ID</th><th>Route</th><th>Date</th><th>Bus</th><th>Amount</th><th>Payment</th><th>Status</th><th>Action</th></tr>
        <?php foreach($bookings as $b): ?>
        <tr>
            <td>#<?= $b['Booking_ID'] ?></td>
            <td><?= htmlspecialchars($b['Source']) ?> → <?= htmlspecialchars($b['Destination']) ?></td>
            <td><?= date('d M Y',strtotime($b['Departure_Date'])) ?><br><small><?= date('h:i A',strtotime($b['Departure_Time'])) ?></small></td>
            <td><?= htmlspecialchars($b['Bus_Number']) ?></td>
            <td>₹<?= number_format($b['Total_Amount'],2) ?></td>
            <td><?= htmlspecialchars($b['Payment_Method']??'—') ?></td>
            <td><span class="badge <?= $b['Status']==='Confirmed'?'badge-green':'badge-red' ?>"><?= $b['Status'] ?></span></td>
            <td><?php if($b['Status']==='Confirmed'): ?>
                <a href="my_bookings.php?cancel=<?= $b['Booking_ID'] ?>" class="btn btn-danger"
                   style="padding:4px 10px;font-size:.8rem" onclick="return confirm('Cancel this booking?')">Cancel</a>
            <?php else: ?>—<?php endif; ?></td>
        </tr>
        <?php
        $pr=mysqli_query($conn,"SELECT * FROM PASSENGER WHERE Booking_ID={$b['Booking_ID']}");
        $pl=[];while($p=mysqli_fetch_assoc($pr))$pl[]=$p['Name'].' (Seat '.$p['Seat_Number'].')';
        if($pl): ?>
        <tr style="background:#f8fbff"><td colspan="8" style="font-size:.83rem;color:#555;padding:5px 14px">
            👥 <?= implode(', ',array_map('htmlspecialchars',$pl)) ?>
        </td></tr>
        <?php endif;
        endforeach; ?>
    </table>
    </div>
    <?php endif; ?>
</div>
</div>
<footer><p>© 2025 BusGo — XIM University DBMS Mini Project</p></footer>
</body></html>
