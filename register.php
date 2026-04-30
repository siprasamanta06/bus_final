<?php
require_once 'config.php';
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass  = $_POST['password'];
    $conf  = $_POST['confirm'];

    if (empty($name)||empty($email)||empty($pass)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($pass) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($pass !== $conf) {
        $error = "Passwords do not match.";
    } else {
        $check = mysqli_query($conn, "SELECT User_ID FROM `USER` WHERE Email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "This email is already registered. <a href='login.php'>Login here</a>.";
        } else {
            $hashed = MD5($pass);
            mysqli_query($conn, "INSERT INTO `USER` (Name, Email, Password) VALUES ('$name','$email','$hashed')");
            $uid = mysqli_insert_id($conn);
            $_SESSION['user_id'] = $uid;
            $_SESSION['name']    = $name;
            $_SESSION['role']    = 'customer';
            header('Location: index.php');
            exit;
        }
    }
}
?>
<?php include 'header.php'; ?>
<div class="auth-card">
    <h2>📝 Create Account</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <div class="form-group">
        <form method="POST">
        <div class="form-group"><label>Full Name</label>
            <input type="text" name="name" placeholder="Your full name" required value="<?= isset($_POST['name'])?htmlspecialchars($_POST['name']):'' ?>"></div>
        <div class="form-group"><label>Email Address</label>
            <input type="email" name="email" placeholder="you@email.com" required value="<?= isset($_POST['email'])?htmlspecialchars($_POST['email']):'' ?>"></div>
        <div class="form-group"><label>Password <small style="color:#888">(min 6 characters)</small></label>
            <input type="password" name="password" placeholder="Create a password" required></div>
        <div class="form-group"><label>Confirm Password</label>
            <input type="password" name="confirm" placeholder="Repeat your password" required></div>
        <button type="submit" class="btn btn-primary btn-full">Register & Continue →</button>
    </form>
    </div>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
<footer><p>© 2025 BusGo — XIM University DBMS Mini Project</p></footer>
</body></html>
