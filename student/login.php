<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../item/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login - Campus Lost & Found</title>
<link rel="stylesheet" href="../css/login.css">
</head>
<body>

<div class="container">

    <aside class="auth-aside">
        <div class="auth-brand">
            <span class="logo-dot"></span>
            Campus Lost &amp; Found
        </div>

        <div class="auth-copy">
            <h1>Lost it? Someone<br>probably found it.</h1>
            <p>Sign in to browse everything reported on campus today, or file your own lost or found report in under a minute.</p>
            <ul class="auth-points">
                <li><span class="tick">✓</span> Real-time lost &amp; found listings</li>
                <li><span class="tick">✓</span> Report items with photos in seconds</li>
                <li><span class="tick">✓</span> Get notified when something's resolved</li>
            </ul>
        </div>

        <div class="auth-foot">&copy; Campus Lost &amp; Found Portal <?php echo date("Y"); ?></div>
    </aside>

    <div class="auth-form-side">
        <div class="form-box">
            <div class="mobile-brand"><span class="logo-dot"></span> Campus Lost &amp; Found</div>

            <h2>Welcome back</h2>
            <p class="subtitle">Login to your account</p>

            <?php
            if (isset($_GET['error'])) {
                echo '<div class="error">' . htmlspecialchars($_GET['error']) . '</div>';
            }
            if (isset($_GET['success'])) {
                echo '<div class="success">' . htmlspecialchars($_GET['success']) . '</div>';
            }
            ?>

            <form action="login_process.php" method="POST">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>

                <button type="submit" name="login">Login</button>
            </form>

            <p class="bottom-text">
                Don't have an account?
                <a href="signup.php">Create Account</a>
            </p>
        </div>
    </div>

</div>

</body>
</html>
