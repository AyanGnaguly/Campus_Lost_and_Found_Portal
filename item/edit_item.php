<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: ../student/login.php?error=Please log in first");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Only the user who reported the item can open it for editing
// (and only while it is still pending or approved)
$stmt = mysqli_prepare($conn, "SELECT * FROM items WHERE id = ? AND user_email = ? AND status IN ('pending','approved')");
mysqli_stmt_bind_param($stmt, "is", $id, $_SESSION['user_email']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
mysqli_close($conn);

if (!$item) {
    header("Location: dashboard.php?msg=cannotedit");
    exit();
}

// Same category list as the report form
$categories = [
    'Electronics'        => 'Electronics',
    'Accessories'        => 'Accessories',
    'Documents/ID Cards' => 'Documents / ID Cards',
    'Books/Stationery'   => 'Books / Stationery',
    'Clothing'           => 'Clothing',
    'Personal Items'     => 'Personal Items',
    'Other'              => 'Other',
];
// keep the saved category selectable even if it is not in the list above
if (!isset($categories[$item['category']])) {
    $categories[$item['category']] = $item['category'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Item - Campus Lost & Found</title>
<link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand-mark"><span class="logo-dot"></span> Campus Lost &amp; Found</div>
        <a href="dashboard.php" class="btn btn-secondary" style="margin-left:auto;">← Back to Listings</a>
    </div>
</header>

<main class="container">
    <div class="form-card">
        <h2>Update Your Item</h2>
        <p class="form-sub">Change any detail below and save. Only you can edit this report.</p>

        <?php if (isset($_GET['error'])): ?>
            <p class="form-error"><?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>

        <form action="update_item.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo intval($item['id']); ?>">

            <label>What are you reporting? *</label>
            <div class="radio-group">
                <label><input type="radio" name="type" value="lost" <?php echo $item['type'] === 'lost' ? 'checked' : ''; ?>> I Lost Something</label>
                <label><input type="radio" name="type" value="found" <?php echo $item['type'] === 'found' ? 'checked' : ''; ?>> I Found Something</label>
            </div>

            <label for="item_name">Item Name *</label>
            <input type="text" id="item_name" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>

            <label for="category">Category *</label>
            <select id="category" name="category" required>
                <?php foreach ($categories as $value => $label): ?>
                    <option value="<?php echo htmlspecialchars($value); ?>" <?php echo $item['category'] === $value ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($item['description']); ?></textarea>

            <label for="location">Location *</label>
            <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($item['location']); ?>" required>

            <label for="date_reported">Date *</label>
            <input type="date" id="date_reported" name="date_reported" value="<?php echo htmlspecialchars($item['date_reported']); ?>" required>

            <label for="reporter_name">Your Name *</label>
            <input type="text" id="reporter_name" name="reporter_name" value="<?php echo htmlspecialchars($item['reporter_name']); ?>" required>

            <label for="contact_info">Contact Phone*</label>
            <input type="text" id="contact_info" name="contact_info" value="<?php echo htmlspecialchars($item['contact_info']); ?>" required>

            <label for="image">Photo (optional)</label>
            <?php if ($item['image']): ?>
                <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="Current photo"
                     style="max-width:160px;border-radius:10px;display:block;margin-bottom:8px;">
                <p class="form-sub" style="margin-bottom:8px;">Current photo. Choose a new file only if you want to replace it.</p>
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/*">

            <button type="submit" class="btn btn-primary btn-full" style="margin-top:22px;">Save Changes</button>
        </form>
    </div>
</main>

<footer class="site-footer">
    <p>Campus Lost & Found Portal — Built for students, by students.</p>
</footer>

</body>
</html>
