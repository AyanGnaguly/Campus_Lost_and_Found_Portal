<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: ../student/login.php?error=Please log in to report an item");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Report an Item - Campus Lost & Found</title>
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
        <h2>Report a Lost or Found Item</h2>
        <p class="form-sub">Fill in as much detail as you can — it helps someone recognize their item faster.</p>

        <form action="save_item.php" method="POST" enctype="multipart/form-data" id="reportForm">

            <label>What are you reporting? *</label>
            <div class="radio-group">
                <label><input type="radio" name="type" value="lost" checked> I Lost Something</label>
                <label><input type="radio" name="type" value="found"> I Found Something</label>
            </div>

            <label for="item_name">Item Name *</label>
            <input type="text" id="item_name" name="item_name" placeholder="e.g. Black Wallet" required>

            <label for="category">Category *</label>
            <select id="category" name="category" required>
                <option value="">-- Select Category --</option>
                <option value="Electronics">Electronics</option>
                <option value="Accessories">Accessories</option>
                <option value="Documents/ID Cards">Documents / ID Cards</option>
                <option value="Books/Stationery">Books / Stationery</option>
                <option value="Clothing">Clothing</option>
                <option value="Personal Items">Personal Items</option>
                <option value="Other">Other</option>
            </select>

            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="4" placeholder="Color, brand, any identifying details..." required></textarea>

            <label for="location">Location *</label>
            <input type="text" id="location" name="location" placeholder="e.g. Library, Canteen, Room 204" required>

            <label for="date_reported">Date *</label>
            <input type="date" id="date_reported" name="date_reported" required>

            <label for="reporter_name">Your Name *</label>
            <input type="text" id="reporter_name" name="reporter_name"
                   value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>"
                   placeholder="Full name" required>

            <label for="contact_info">Contact Phone*</label>
            <input type="text" id="contact_info" name="contact_info"
                   placeholder="How can people reach you?" required>

            <label for="image">Photo (optional)</label>
            <input type="file" id="image" name="image" accept="image/*">

            <p id="formError" class="form-error"></p>

            <button type="submit" class="btn btn-primary btn-full">Submit Report</button>
        </form>
    </div>
</main>

<footer class="site-footer">
    <p>Campus Lost & Found Portal — Built for students, by students.</p>
</footer>

</body>
</html>
