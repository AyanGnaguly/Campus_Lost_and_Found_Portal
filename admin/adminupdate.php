<?php
include '../config.php';
session_start();

$n = $_SESSION['Email'];

$sql = "SELECT * FROM admin where Email='$n'";
$r1 = mysqli_query($conn, $sql);
$result = mysqli_fetch_assoc($r1);



if ($n == $result['Email']) {
    $name = $result['Name'];
    $email = $result['Email'];
    $pass = $result['Password'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Update Admin - Campus Lost & Found</title>
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .admin-topbar .topbar-right { display:flex; align-items:center; gap:10px; }
        .admin-topbar .logout-btn {
            display:inline-block;
            font-size:12.5px; font-weight:700; letter-spacing:.3px; text-transform:uppercase;
            text-decoration:none; color:#0b3a37; background:#fff;
            padding:6px 15px; border-radius:20px;
            transition:transform .15s ease, box-shadow .15s ease;
        }
        .admin-topbar .logout-btn:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(0,0,0,.2); }
    </style>
</head>
<body>

<header class="admin-topbar">
    <div class="container">
        <div class="brand-mark"><span class="logo-dot"></span> Campus Lost &amp; Found</div>
        <div class="topbar-right">
            <span class="tag">Admin Dashboard</span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</header>

<h2 style="text-align:center;max-width:none;margin:32px auto 4px;">Update Your Admin Profile</h2>
<p style="text-align:center;color:var(--text-muted);font-size:.88rem;margin-bottom:8px;">Changes apply immediately to your login credentials.</p>

<form method="POST" class="update-form">
    <label>Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

    <label>Password</label>
    <input type="text" name="pass" value="<?php echo htmlspecialchars($pass); ?>" required>

    <button type="submit" name="update">Save Changes</button>
</form>

</body>
</html>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Nn = htmlspecialchars($_POST['name']);
    $Ne = htmlspecialchars($_POST['email']);
    $Np = htmlspecialchars($_POST['pass']);
    $uq = "UPDATE admin SET Name ='$Nn',Email='$Ne',Password ='$Np' WHERE Email ='$n'";
    mysqli_query($conn, $uq);

    header("Location: database.php");
    exit();
}
}

?>
