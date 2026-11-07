<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: ../student/login.php?error=Please log in first");
    exit();
}

$msg = 'notallowed';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // force it to be a number for safety

    // Only an APPROVED item can be marked resolved.
    // Pending / rejected items cannot, and a resolved item is final (cannot be changed back).
    $stmt = mysqli_prepare($conn, "UPDATE items SET status = 'resolved' WHERE id = ? AND status = 'approved'");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $msg = 'resolved';
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
header("Location: dashboard.php?msg=" . $msg);
exit();
?>
