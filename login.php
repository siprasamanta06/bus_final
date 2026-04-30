<?php
require_once 'config.php';
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass  = MD5($_POST['password']);
    $res   = mysqli_query($conn, "SELECT * FROM `USER` WHERE Email='$email' AND Password='$pass'");
    if ($row = mysqli_fetch_assoc($res)) {
        $_SESSION['user_id'] = $row['User_ID'];
        $_SESSION['name']    = $row['Name'];
        $_SESSION['role']    = $row['Role'];
        header('Location: '.($row['Role']==='admin'?'admin/dashboard.php':'index.php'));
        exit;
    } else {
        $error = "Incorrect email or password. Please try again.";
    }
}
?>
<?php include 'header.php'; ?>
<div class="auth-card">
    <h2>🔐 Login</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <?php if (isset($_GET['registered'])): ?><div class="alert alert-success">Account created! Please login.</div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Email Address</label>
            <input type="email" name="email" placeholder="you@email.com" required value="<?= isset($_POST['email'])?htmlspecialchars($_POST['email']):'' ?>"></div>
        <div class="form-group"><label>Password</label>
            <input type="password" name="password" placeholder="Your password" required></div>
        <button type="submit" class="btn btn-primary btn-full">Login →</button>
    </form>
    <p>No account yet? <a href="register.php">Register here</a></p>
    <p style="margin-top:10px;font-size:.8rem;color:#aaa">Admin: admin@bus.com / admin123</p>
</div>
<footer><p>© 2025 BusGo — XIM University DBMS Mini Project</p></footer>
</body></html>
