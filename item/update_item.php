<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: ../student/login.php?error=Please log in first");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit();
}

$user_email = $_SESSION['user_email'];
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

// ---------- Make sure this item belongs to the logged-in user ----------
$check = mysqli_prepare($conn, "SELECT image FROM items WHERE id = ? AND user_email = ? AND status IN ('pending','approved')");
mysqli_stmt_bind_param($check, "is", $id, $user_email);
mysqli_stmt_execute($check);
$checkRes = mysqli_stmt_get_result($check);
$existing = mysqli_fetch_assoc($checkRes);
mysqli_stmt_close($check);

if (!$existing) {
    mysqli_close($conn);
    header("Location: dashboard.php?msg=cannotedit");
    exit();
}

// ---------- Collect & clean form data ----------
$type           = isset($_POST['type']) ? $_POST['type'] : '';
$item_name      = trim($_POST['item_name'] ?? '');
$category       = trim($_POST['category'] ?? '');
$description    = trim($_POST['description'] ?? '');
$location       = trim($_POST['location'] ?? '');
$date_reported  = $_POST['date_reported'] ?? '';
$reporter_name  = trim($_POST['reporter_name'] ?? '');
$contact_info   = trim($_POST['contact_info'] ?? '');

if (!in_array($type, ['lost', 'found'], true) ||
    $item_name === '' || $category === '' || $description === '' ||
    $location === '' || $date_reported === '' || $reporter_name === '' || $contact_info === '') {
    mysqli_close($conn);
    header("Location: edit_item.php?id=" . $id . "&error=" . urlencode("Please fill in all required fields."));
    exit();
}

// ---------- Image: keep the old one unless a new one is uploaded ----------
$image_name = $existing['image'];
$old_image  = $existing['image'];
$new_image_saved = false;

if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowed)) {
        $new_name = uniqid('item_', true) . '.' . $ext;

        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $new_name)) {
            $image_name = $new_name;
            $new_image_saved = true;
        }
    }
}

// ---------- Save (the WHERE clause again requires the owner's email) ----------
$stmt = mysqli_prepare(
    $conn,
    "UPDATE items
     SET type = ?, item_name = ?, category = ?, description = ?, location = ?,
         date_reported = ?, reporter_name = ?, contact_info = ?, image = ?
     WHERE id = ? AND user_email = ? AND status IN ('pending','approved')"
);
mysqli_stmt_bind_param(
    $stmt,
    "sssssssssis",
    $type, $item_name, $category, $description, $location,
    $date_reported, $reporter_name, $contact_info, $image_name,
    $id, $user_email
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // a new photo replaced the old one, so remove the old file from disk
    if ($new_image_saved && $old_image) {
        $old_path = 'uploads/' . basename($old_image);
        if (is_file($old_path)) {
            unlink($old_path);
        }
    }

    header("Location: dashboard.php?msg=updated");
    exit();
} else {
    die("Something went wrong: " . mysqli_stmt_error($stmt));
}
?>
