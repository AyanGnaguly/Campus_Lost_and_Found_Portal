<?php

include "../config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup.php");
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';


// Check empty fields

if ($name === '' || $email === '' || $password === '' || $confirm_password === '') {
    header("Location: signup.php?error=All fields are required");
    exit();
}


// Check password

if ($password !== $confirm_password) {
    header("Location: signup.php?error=Passwords do not match");
    exit();
}


// Check password length

if (strlen($password) < 6) {
    header("Location: signup.php?error=Password must contain at least 6 characters");
    exit();
}


// Check email

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: signup.php?error=Invalid email address");
    exit();
}


// Check whether email already exists

$check = mysqli_prepare($conn, "SELECT id FROM reg WHERE email = ?");

mysqli_stmt_bind_param($check, "s", $email);

mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {

    mysqli_stmt_close($check);

    header("Location: signup.php?error=Email already registered");
    exit();
}

mysqli_stmt_close($check);


// Insert user (password stored as plain text, as requested)

$sql = "INSERT INTO reg
        (name, email, password)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $name,
    $email,
    $password
);


if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    header("Location: login.php?success=Account created successfully. Please login.");
    exit();

} else {

    mysqli_stmt_close($stmt);

    header("Location: signup.php?error=Something went wrong. Please try again.");
    exit();
}

?>