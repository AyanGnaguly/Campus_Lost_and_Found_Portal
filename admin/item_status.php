<?php
include '../config.php';

// Admin verification step:  pending -> approved  (or  pending -> rejected)
$id     = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($id > 0 && in_array($action, ['approve', 'reject'], true)) {
    $new = ($action === 'approve') ? 'approved' : 'rejected';

    // Only items that are still pending can be reviewed
    $stmt = mysqli_prepare($conn, "UPDATE items SET status = ? WHERE id = ? AND status = 'pending'");
    mysqli_stmt_bind_param($stmt, "si", $new, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_close($conn);
    header("Location: database.php?item=" . $new . "#pending");
    exit();
}

mysqli_close($conn);
header("Location: database.php");
exit();
?>
