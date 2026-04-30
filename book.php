<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$schedule_id = isset($_GET['schedule_id']) ? (int)$_GET['schedule_id'] : 0;
$step = isset($_POST['step']) ? (int)$_POST['step'] : 1;

$sr = mysqli_query($conn, "SELECT S.*,B.Bus_Number,B.Bus_Type,B.Total_Seats,R.Source,R.Destination,R.Distance
    FROM SCHEDULE S JOIN BUS B ON S.Bus_ID=B.Bus_ID JOIN ROUTE R ON S.Route_ID=R.Route_ID
    WHERE S.Schedule_ID=$schedule_id");
if (!$sr || mysqli_num_rows($sr)===0) die("<div class='container'><div class='alert alert-error' style='margin-top:40px'>Invalid schedule.</div></div>");
$sched = mysqli_fetch_assoc($sr);

$bookedSeats = [];
$bs = mysqli_query($conn,"SELECT P.Seat_Number FROM PASSENGER P JOIN BOOKING BK ON P.Booking_ID=BK.Booking_ID WHERE BK.Schedule_ID=$schedule_id AND BK.Status='Confirmed'");
while ($b=mysqli_fetch_assoc($bs)) $bookedSeats[]=$b['Seat_Number'];

// STEP 3: Save booking
if ($step===3 && $_SERVER['REQUEST_METHOD']==='POST') {
    $seats      = explode(',', $_POST['seats_selected']);
    $names      = $_POST['pax_name'];
    $ages       = $_POST['pax_age'];
    $genders    = $_POST['pax_gender'];
    $pay_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $total      = count($seats) * $sched['Fare'];
    $uid        = $_SESSION['user_id'];

    mysqli_query($conn,"INSERT INTO BOOKING (Total_Amount,User_ID,Schedule_ID) VALUES ($total,$uid,$schedule_id)");
    $bid = mysqli_insert_id($conn);
    foreach ($seats as $i=>$seat) {
        $seat = mysqli_real_escape_string($conn,trim($seat));
        $nm   = mysqli_real_escape_string($conn,trim($names[$i]));
        $ag   = (int)$ages[$i];
        $gn   = mysqli_real_escape_string($conn,$genders[$i]);
        mysqli_query($conn,"INSERT INTO PASSENGER (Name,Age,Gender,Seat_Number,Booking_ID) VALUES ('$nm',$ag,'$gn','$seat',$bid)");
    }
    mysqli_query($conn,"INSERT INTO PAYMENT (Amount,Payment_Method,Booking_ID) VALUES ($total,'$pay_method',$bid)");
    mysqli_query($conn,"UPDATE SCHEDULE SET Available_Seats=Available_Seats-".count($seats)." WHERE Schedule_ID=$schedule_id");
    header("Location: booking_confirm.php?id=$bid"); exit;
}
?>
<?php include 'header.php'; ?>
<div class="container">
<div class="card">
    <!-- Trip bar -->
    <div style="background:#f0f6ff;border-radius:8px;padding:12px 16px;margin-bottom:18px;display:flex;gap:20px;flex-wrap:wrap;font-size:.9rem">
        <span><strong><?= htmlspecialchars($sched['Source']) ?> → <?= htmlspecialchars($sched['Destination']) ?></strong></span>
        <span>📅 <?= date('d M Y',strtotime($sched['Departure_Date'])) ?></span>
        <span>🕐 <?= date('h:i A',strtotime($sched['Departure_Time'])) ?> → <?= date('h:i A',strtotime($sched['Arrival_Time'])) ?></span>
        <span>🚌 <?= htmlspecialchars($sched['Bus_Number']) ?> (<?= $sched['Bus_Type'] ?>)</span>
        <span>💰 ₹<?= number_format($sched['Fare'],2) ?>/seat</span>
    </div>

    <!-- Steps -->
    <div class="steps">
        <div class="step <?= $step>=1?'active':'' ?>">1. Select Seats</div>
        <div class="step <?= $step>=2?'active':'' ?>">2. Passenger Details</div>
        <div class="step <?= $step>=3?'active':'' ?>">3. Payment</div>
    </div>

<?php if ($step===1): ?>
    <h2>Select Your Seat(s)</h2>
    <div class="seat-legend">
        <span><span class="dot dot-free"></span> Available</span>
        <span><span class="dot dot-booked"></span> Booked</span>
        <span><span class="dot dot-selected"></span> Selected</span>
    </div>
    <div class="seat-grid" id="seatGrid">
    <?php
   
    $labels=['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'];
    $total=$sched['Total_Seats']; $cols=4;
    for($r=0;$r<ceil($total/$cols);$r++) for($c=1;$c<=$cols;$c++) {
        $n=$r*$cols+$c; if($n>$total) break;
        $sl=$labels[$r].$c;
        $cls=in_array($sl,$bookedSeats)?'booked':'';
        echo "<div class='seat $cls' data-seat='$sl' onclick='toggleSeat(this)'>$sl</div>";
    }
    ?>
    </div>
    <p style="margin-top:10px;color:#666;font-size:.87rem">Selected: <span id="selList">None</span></p>
    <form method="POST" action="book.php?schedule_id=<?= $schedule_id ?>" id="seatForm">
        <input type="hidden" name="step" value="2">
        <input type="hidden" name="seats_selected" id="seatsInput">
        <button type="submit" class="btn btn-primary btn-full" onclick="return submitSeats()">Continue →</button>
    </form>
    <script>
    let sel=[];
    function toggleSeat(el){
        if(el.classList.contains('booked'))return;
        const s=el.dataset.seat;
        if(el.classList.contains('selected')){el.classList.remove('selected');sel=sel.filter(x=>x!==s);}
        else{el.classList.add('selected');sel.push(s);}
        document.getElementById('selList').textContent=sel.length?sel.join(', '):'None';
    }
    function submitSeats(){
        if(!sel.length){alert('Please select at least one seat.');return false;}
        document.getElementById('seatsInput').value=sel.join(',');return true;
    }
    </script>

<?php elseif($step===2): ?>
    <?php $seats=explode(',',$_POST['seats_selected']); ?>
    <h2>Passenger Details</h2>
    <form method="POST" action="book.php?schedule_id=<?= $schedule_id ?>">
        <input type="hidden" name="step" value="3">
        <input type="hidden" name="seats_selected" value="<?= htmlspecialchars($_POST['seats_selected']) ?>">
        <?php foreach($seats as $i=>$seat): ?>
        <div style="border:1px solid #d0d7e2;border-radius:8px;padding:14px 18px;margin-bottom:12px">
            <h3 style="margin-bottom:12px;color:#1a3c6e">Passenger <?= $i+1 ?> — Seat <span class="badge badge-blue"><?= htmlspecialchars(trim($seat)) ?></span></h3>
            <div class="form-row">
                <div class="form-group"><label>Full Name</label>
                    <input type="text" name="pax_name[]" required placeholder="Full name"></div>
                <div class="form-group"><label>Age</label>
                    <input type="number" name="pax_age[]" required min="1" max="120" placeholder="Age"></div>
                <div class="form-group"><label>Gender</label>
                    <select name="pax_gender[]"><option>Male</option><option>Female</option><option>Other</option></select></div>
            </div>
        </div>
        <?php endforeach; ?>
        <div style="border:1px solid #d0d7e2;border-radius:8px;padding:14px 18px;margin-bottom:12px">
            <h3 style="margin-bottom:12px;color:#1a3c6e">Payment Method</h3>
            <div class="form-group"><select name="payment_method" required>
                <option>UPI</option><option>Credit Card</option><option>Debit Card</option>
                <option>Net Banking</option><option>Cash</option>
            </select></div>
        </div>
        <div style="background:#f0f6ff;border-radius:8px;padding:12px 16px;margin-bottom:14px;font-size:.95rem">
            <strong>Total: ₹<?= number_format(count($seats)*$sched['Fare'],2) ?></strong>
            (<?= count($seats) ?> seat(s) × ₹<?= number_format($sched['Fare'],2) ?>)
        </div>
        <button type="submit" class="btn btn-success btn-full">✅ Confirm Booking & Pay</button>
    </form>
<?php endif; ?>
</div>
</div>
<footer><p>© 2025 BusGo — XIM University DBMS Mini Project</p></footer>
</body></html>
