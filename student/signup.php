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
<title>Sign Up - Campus Lost & Found</title>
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
            <h1>Join your campus's lost &amp; found network.</h1>
            <p>Create an account to report items, track claims, and help reunite belongings with their owners.</p>
            <ul class="auth-points">
                <li><span class="tick">✓</span> Free for every student</li>
                <li><span class="tick">✓</span> Takes less than a minute to set up</li>
                <li><span class="tick">✓</span> Your listings stay tied to your account</li>
            </ul>
        </div>

        <div class="auth-foot">&copy; Campus Lost &amp; Found Portal <?php echo date("Y"); ?></div>
    </aside>

    <div class="auth-form-side">
        <div class="form-box">
            <div class="mobile-brand"><span class="logo-dot"></span> Campus Lost & Found</div>

            <h2>Create account</h2>
            <p class="subtitle">Sign up to continue</p>

            <?php
            if (isset($_GET['error'])) {
                echo '<div class="error">' . htmlspecialchars($_GET['error']) . '</div>';
            }
            if (isset($_GET['success'])) {
                echo '<div class="success">' . htmlspecialchars($_GET['success']) . '</div>';
            }
            ?>

            <form action="signup_process.php" method="POST" enctype="multipart/form-data">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>

                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>

                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm password" required>

                <button type="submit" name="signup">Sign Up</button>
            </form>

            <p class="bottom-text">
                Already have an account?
                <a href="login.php">Login</a>
            </p>
        </div>
    </div>

</div>

</body>
</html>
