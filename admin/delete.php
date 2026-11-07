<?php
include '../config.php';
session_start();

if ($_GET['action'] === 'admin') {
    if (isset($_GET['email'])) {
        $email = $_GET['email'];

        $stmt2 = mysqli_prepare($conn, "DELETE FROM admin WHERE Email = ?");
        mysqli_stmt_bind_param($stmt2, "s", $email);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);
        header("Location: ../admin/database.php?admin=deleted");
        exit();
    }
}

if ($_GET['action'] === 'reg') {
    if (isset($_GET['email'])) {
        $email = $_GET['email'];

        $stmt4 = mysqli_prepare($conn, "DELETE FROM items WHERE user_email = ?");
        mysqli_stmt_bind_param($stmt4, "s", $email);
        mysqli_stmt_execute($stmt4);
        mysqli_stmt_close($stmt4);

        $stmt3 = mysqli_prepare($conn, "DELETE FROM reg WHERE email = ?");
        mysqli_stmt_bind_param($stmt3, "s", $email);
        mysqli_stmt_execute($stmt3);
        mysqli_stmt_close($stmt3);
        header("Location: ../admin/database.php?reg=deleted");
        exit();
    }
}

if ($_GET['action'] === 'item') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);

        $stmt1 = mysqli_prepare($conn, "DELETE FROM items WHERE id = ?");
        mysqli_stmt_bind_param($stmt1, "i", $id);
        mysqli_stmt_execute($stmt1);
        mysqli_stmt_close($stmt1);
        header("Location: ../admin/database.php?item=deleted");
        exit();
    }
}

mysqli_close($conn);
exit();
?>
