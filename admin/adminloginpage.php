<?php
include '../config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $n = $_POST['name'];
    $p = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE Name = ? AND Password = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $n, $p);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $a = mysqli_fetch_assoc($result);
        if ($a['Name'] == $n && $a['Password'] == $p) {
            mysqli_stmt_close($stmt);
            header("Location: database.php");
            exit();
        } else {
            $message = "Invalid Password";
        }

    } else {
        $message = "User not found";
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - Campus Lost & Found</title>
<link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin-login">

<div class="login-box">
    <div class="badge-icon">🛡️</div>
    <h2>Admin Login</h2>
    <p class="subtitle">Restricted access for admins &amp; operators</p>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
    </form>
</div>

<?php if ($message != ""): ?>
<script>alert('<?php echo $message; ?>');</script>
<?php endif; ?>

</body>
</html>