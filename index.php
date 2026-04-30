<?php
require_once 'config.php';
$results = [];
$searched = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $source      = mysqli_real_escape_string($conn, trim($_POST['source']));
    $destination = mysqli_real_escape_string($conn, trim($_POST['destination']));
    $date        = mysqli_real_escape_string($conn, $_POST['travel_date']);
    $searched    = true;

    $sql = "SELECT S.Schedule_ID, S.Departure_Time, S.Arrival_Time, S.Departure_Date,
                   S.Fare, S.Available_Seats,
                   B.Bus_Number, B.Bus_Type,
                   R.Source, R.Destination, R.Distance
            FROM SCHEDULE S
            JOIN BUS   B ON S.Bus_ID   = B.Bus_ID
            JOIN ROUTE R ON S.Route_ID = R.Route_ID
            WHERE R.Source = '$source'
              AND R.Destination = '$destination'
              AND S.Departure_Date = '$date'
              AND S.Available_Seats > 0
            ORDER BY S.Departure_Time";

    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) $results[] = $row;
}

// Get all cities
$cities = [];
$cr = mysqli_query($conn, "SELECT DISTINCT Source AS city FROM ROUTE UNION SELECT DISTINCT Destination FROM ROUTE ORDER BY city");
while ($c = mysqli_fetch_assoc($cr)) $cities[] = $c['city'];
?>
<?php include 'header.php'; ?>
<div class="hero">
    <h1>🚌 Book Your Bus Ticket</h1>
    <p>Comfortable, affordable bus travel across India</p>
    <div class="search-box">
        <h2>Search Available Buses</h2>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>From</label>
                    <select name="source" required>
                        <option value="">-- Select Source --</option>
                        <?php foreach ($cities as $c): ?>
                        <option value="<?= htmlspecialchars($c) ?>" <?= (isset($_POST['source'])&&$_POST['source']==$c)?'selected':'' ?>><?= htmlspecialchars($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>To</label>
                    <select name="destination" required>
                        <option value="">-- Select Destination --</option>
                        <?php foreach ($cities as $c): ?>
                        <option value="<?= htmlspecialchars($c) ?>" <?= (isset($_POST['destination'])&&$_POST['destination']==$c)?'selected':'' ?>><?= htmlspecialchars($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Travel Date</label>
                    <input type="date" name="travel_date" required
                           value="<?= isset($_POST['travel_date'])?htmlspecialchars($_POST['travel_date']):date('Y-m-d', strtotime('+1 day')) ?>">
                </div>
                <div class="form-group" style="justify-content:flex-end;padding-top:20px">
                    <button type="submit" class="btn btn-primary">Search 🔍</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="container">
    <?php if ($searched): ?>
    <div class="card">
        <h2>
            <?php if (!empty($results)): ?>
                <?= count($results) ?> Bus(es) Found — <?= htmlspecialchars($_POST['source']) ?> → <?= htmlspecialchars($_POST['destination']) ?> on <?= date('d M Y', strtotime($_POST['travel_date'])) ?>
            <?php else: ?>
                No Buses Found
            <?php endif; ?>
        </h2>
        <?php if (empty($results)): ?>
            <div class="alert alert-info">No buses available for this route on the selected date. Try a different date or route.</div>
        <?php else: ?>
            <?php foreach ($results as $r): ?>
            <div class="bus-card">
                <div class="bus-info">
                    <h3><?= htmlspecialchars($r['Bus_Number']) ?> &nbsp;<span class="badge badge-blue"><?= htmlspecialchars($r['Bus_Type']) ?></span></h3>
                    <p>🕐 <?= date('h:i A', strtotime($r['Departure_Time'])) ?> → <?= date('h:i A', strtotime($r['Arrival_Time'])) ?></p>
                    <p>📍 <?= htmlspecialchars($r['Source']) ?> → <?= htmlspecialchars($r['Destination']) ?> &nbsp;|&nbsp; 📏 <?= $r['Distance'] ?> km</p>
                    <p>💺 <strong><?= $r['Available_Seats'] ?></strong> seats available</p>
                </div>
                <div class="bus-fare">
                    <div class="fare-amt">₹<?= number_format($r['Fare'], 2) ?></div>
                    <small>per seat</small><br>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="book.php?schedule_id=<?= $r['Schedule_ID'] ?>" class="btn btn-success" style="margin-top:10px">Book Now</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary" style="margin-top:10px">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php else: ?>
    <div class="card" style="text-align:center;padding:36px 20px">
        <h2 style="border:none">Popular Routes</h2>
        <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin-top:20px">
            <?php
            $popular = [
                ['Bhubaneswar','Kolkata'],['Bhubaneswar','Puri'],
                ['Delhi','Jaipur'],['Mumbai','Pune'],
                ['Chennai','Bangalore'],['Kolkata','Ranchi'],
            ];
            foreach ($popular as $p): ?>
            <form method="POST" style="display:inline">
                <input type="hidden" name="source" value="<?= $p[0] ?>">
                <input type="hidden" name="destination" value="<?= $p[1] ?>">
                <input type="hidden" name="travel_date" value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                <button type="submit" class="btn btn-primary" style="font-size:.85rem;padding:8px 16px">
                    <?= $p[0] ?> → <?= $p[1] ?>
                </button>
            </form>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<footer><p>© 2025 BusGo — XIM University DBMS Mini Project | Sipra Supriya Samanta & Somya Priyadarsini Sahoo</p></footer>
</body></html>
