<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$bid = (int)($_GET['id']??0);

$res = mysqli_query($conn,"SELECT BK.*,U.Name AS UN,U.Email,S.Departure_Date,S.Departure_Time,S.Arrival_Time,
    B.Bus_Number,B.Bus_Type,R.Source,R.Destination,P.Amount,P.Payment_Method
    FROM BOOKING BK
    JOIN `USER` U ON BK.User_ID=U.User_ID
    JOIN SCHEDULE S ON BK.Schedule_ID=S.Schedule_ID
    JOIN BUS B ON S.Bus_ID=B.Bus_ID
    JOIN ROUTE R ON S.Route_ID=R.Route_ID
    LEFT JOIN PAYMENT P ON BK.Booking_ID=P.Booking_ID
    WHERE BK.Booking_ID=$bid AND BK.User_ID={$_SESSION['user_id']}");

if (!$res||mysqli_num_rows($res)===0) die("<div class='container'><div class='alert alert-error' style='margin-top:40px'>Booking not found.</div></div>");
$bk=mysqli_fetch_assoc($res);
$pax=[]; $pr=mysqli_query($conn,"SELECT * FROM PASSENGER WHERE Booking_ID=$bid");
while($p=mysqli_fetch_assoc($pr)) $pax[]=$p;
?>
<?php include 'header.php'; ?>
<div class="container" style="max-width:640px">
    <div class="card" style="text-align:center">
        <div style="font-size:3rem">✅</div>
        <h2 style="color:#1a8a4a;border:none;margin-top:8px">Booking Confirmed!</h2>
        <p style="color:#666">Your ticket has been booked successfully.</p>
    </div>
    <div class="card">
        <h2>Booking Details</h2>
        <table class="results-table">
            <tr><td><strong>Booking ID</strong></td><td>#<?= $bk['Booking_ID'] ?></td></tr>
            <tr><td><strong>Passenger</strong></td><td><?= htmlspecialchars($bk['UN']) ?></td></tr>
            <tr><td><strong>Route</strong></td><td><?= htmlspecialchars($bk['Source']) ?> → <?= htmlspecialchars($bk['Destination']) ?></td></tr>
            <tr><td><strong>Date</strong></td><td><?= date('d M Y',strtotime($bk['Departure_Date'])) ?></td></tr>
            <tr><td><strong>Time</strong></td><td><?= date('h:i A',strtotime($bk['Departure_Time'])) ?> → <?= date('h:i A',strtotime($bk['Arrival_Time'])) ?></td></tr>
            <tr><td><strong>Bus</strong></td><td><?= htmlspecialchars($bk['Bus_Number']) ?> (<?= $bk['Bus_Type'] ?>)</td></tr>
            <tr><td><strong>Amount Paid</strong></td><td>₹<?= number_format($bk['Total_Amount'],2) ?></td></tr>
            <tr><td><strong>Payment</strong></td><td><?= htmlspecialchars($bk['Payment_Method']??'-') ?></td></tr>
            <tr><td><strong>Status</strong></td><td><span class="badge badge-green">Confirmed</span></td></tr>
        </table>
    </div>
    <div class="card">
        <h2>Passengers</h2>
        <table class="results-table">
            <tr><th>Seat</th><th>Name</th><th>Age</th><th>Gender</th></tr>
            <?php foreach($pax as $p): ?>
            <tr>
                <td><span class="badge badge-blue"><?= htmlspecialchars($p['Seat_Number']) ?></span></td>
                <td><?= htmlspecialchars($p['Name']) ?></td>
                <td><?= $p['Age'] ?></td>
                <td><?= $p['Gender'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <div style="display:flex;gap:12px">
        <a href="my_bookings.php" class="btn btn-primary" style="flex:1;text-align:center">My Bookings</a>
        <a href="index.php" class="btn btn-success" style="flex:1;text-align:center">Book Another</a>
    </div>
</div>
<footer><p>© 2025 BusGo — XIM University DBMS Mini Project</p></footer>
</body></html>
