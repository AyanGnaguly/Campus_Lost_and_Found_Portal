<?php
session_start();
include "../config.php";

// if ($_SERVER["REQUEST_METHOD"] !== "POST") {
//     header("Location: login.php");
//     exit();
// }

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: login.php?error=Please enter both email and password");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT id, name, email, password FROM reg WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
    

    if ($password === $user['password']) {
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        header("Location: ../item/dashboard.php");
        exit();
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: login.php?error=Invalid email or password");
exit();
?>
