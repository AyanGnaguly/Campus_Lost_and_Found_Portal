<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: ../student/login.php?error=Please log in to report an item");
    exit();
}

// Only proceed if the form was actually submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---------- Collect & clean form data ----------
    $type           = $_POST['type'];
    $item_name      = trim($_POST['item_name']);
    $category       = trim($_POST['category']);
    $description    = trim($_POST['description']);
    $location       = trim($_POST['location']);
    $date_reported  = $_POST['date_reported'];
    $reporter_name  = trim($_POST['reporter_name']);
    $contact_info   = trim($_POST['contact_info']);
    $image_name     = null;

    // ---------- Basic validation ----------
    if (empty($item_name) || empty($category) || empty($description) ||
        empty($location) || empty($date_reported) || empty($reporter_name) || empty($contact_info)) {
        die("Please fill in all required fields. <a href='report.php'>Go back</a>");
    }

    // ---------- Handle image upload (optional) ----------
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $image_name = uniqid('item_', true) . '.' . $ext;
            $upload_path = 'uploads/' . $image_name;

            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
        }
    }
    $user_email = $_SESSION['user_email'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO items (user_email, type, item_name, category, description, location, date_reported, reporter_name, contact_info, image, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
    );
    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssss",
        $user_email, $type, $item_name, $category, $description, $location,
        $date_reported, $reporter_name, $contact_info, $image_name
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php?msg=submitted");
        exit();
    } else {
        die("Something went wrong: " . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

} else {
    header("Location: report.php");
    exit();
}
?>
