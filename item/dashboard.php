<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: ../student/login.php?error=Please log in first");
    exit();
}

// Only APPROVED items are shown as cards on the dashboard.
// Rejected, pending and resolved items stay in the database but are not displayed here.
$sql = "SELECT * FROM items WHERE status = 'approved' ORDER BY created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}
$countShown = count($items);

// Stat cards: counted from every approved + resolved item (hidden resolved items still count)
$countLost = 0;
$countFound = 0;
$countResolved = 0;
$countTotal = 0;
$statSql = "select type, status, count(*) as c from items where status in ('approved','resolved') group by type, status";
$statStmt = mysqli_prepare($conn, $statSql);
mysqli_stmt_execute($statStmt);
$statRes = mysqli_stmt_get_result($statStmt);
while ($s = mysqli_fetch_assoc($statRes)) {
    $c = (int)$s['c'];
    $countTotal += $c;
    if ($s['type'] === 'lost')  $countLost  += $c;
    if ($s['type'] === 'found') $countFound += $c;
    if ($s['status'] === 'resolved') $countResolved += $c;
}
mysqli_stmt_close($statStmt);

$initials = strtoupper(substr($_SESSION['user_name'], 0, 1));

// This student's own reports that are still waiting for (or were refused by) the admin
$pendingMine = 0;
$rejectedMine = 0;
$mine = mysqli_prepare($conn, "select status, count(*) as c from items where user_email=? and status in ('pending','rejected') group by status");
mysqli_stmt_bind_param($mine, "s", $_SESSION['user_email']);
mysqli_stmt_execute($mine);
$mineRes = mysqli_stmt_get_result($mine);
while ($m = mysqli_fetch_assoc($mineRes)) {
    if ($m['status'] === 'pending')  $pendingMine  = (int)$m['c'];
    if ($m['status'] === 'rejected') $rejectedMine = (int)$m['c'];
}
mysqli_stmt_close($mine);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Campus Lost & Found Portal</title>
<link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand-mark"><span class="logo-dot"></span> Campus Lost &amp; Found</div>
        <div class="user-chip">
            <span class="avatar"><?php echo htmlspecialchars($initials); ?></span>
            <span class="greeting">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        </div>
        <a href="listing.php" class="btn btn-secondary">📋 Listing</a>
        <a href="report.php" class="btn btn-primary">+ Report an Item</a>
        <a href="../student/logout.php" class="btn btn-secondary">Logout</a>
    </div>
</header>

<main class="container">

    <div class="page-heading">
        <div>
            <h1>Campus listings</h1>
            <p>Everything reported lost or found across campus.</p>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-card total">
            <span class="stat-icon">📋</span>
            <div><div class="stat-value"><?php echo $countTotal; ?></div><div class="stat-label">Total</div></div>
        </div>
        <div class="stat-card lost">
            <span class="stat-icon">❗</span>
            <div><div class="stat-value"><?php echo $countLost; ?></div><div class="stat-label">Lost</div></div>
        </div>
        <div class="stat-card found">
            <span class="stat-icon">🔎</span>
            <div><div class="stat-value"><?php echo $countFound; ?></div><div class="stat-label">Found</div></div>
        </div>
        <div class="stat-card resolved">
            <span class="stat-icon">✅</span>
            <div><div class="stat-value"><?php echo $countResolved; ?></div><div class="stat-label">Resolved</div></div>
        </div>
    </div>

    <!-- Success message after adding/updating -->
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert" style="margin-top:22px;">
            <?php
                if ($_GET['msg'] === 'submitted' || $_GET['msg'] === 'added') echo "✅ Report submitted! It will appear here once an admin approves it.";
                if ($_GET['msg'] === 'notallowed') echo "⚠️ That item can't be marked resolved (it's not approved, or it's already resolved).";
                if ($_GET['msg'] === 'resolved') echo "✅ Item marked as resolved.";
                if ($_GET['msg'] === 'updated') echo "✅ Item updated.";
                if ($_GET['msg'] === 'cannotedit') echo "⚠️ You can only edit your own items.";
                if ($_GET['msg'] === 'deleted') echo "🗑️ Item deleted.";
            ?>
        </div>
    <?php endif; ?>

    <?php if ($pendingMine > 0): ?>
        <div class="alert" style="margin-top:22px;background:#fff7e0;color:#8a5a00;border-color:#f3dfa5;">
            ⏳ <?php echo $pendingMine; ?> of your report<?php echo $pendingMine > 1 ? 's are' : ' is'; ?> waiting for admin approval.
        </div>
    <?php endif; ?>
    <?php if ($rejectedMine > 0): ?>
        <div class="alert" style="margin-top:22px; background:#fdecea; color:#b3332e; border-color:#f6c7c3;">
            ❌ <?php echo $rejectedMine; ?> of your report<?php echo $rejectedMine > 1 ? 's were' : ' was'; ?> rejected by the admin.
        </div>
    <?php endif; ?>

    <!-- Items Grid -->
    <div class="items-grid">
        <?php if ($countShown === 0): ?>
            <p class="no-items">Lost and found items will appear here.</p>
        <?php else: ?>
            <?php foreach ($items as $row): ?>
                <div class="item-card">
                    <span class="badge badge-<?php echo $row['type']; ?>">
                        <?php echo strtoupper($row['type']); ?>
                    </span>

                    <?php if ($row['image']): ?>
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="item-image" alt="Item photo">
                    <?php endif; ?>

                    <h3><?php echo htmlspecialchars($row['item_name']); ?></h3>
                    <p class="category">📁 <?php echo htmlspecialchars($row['category']); ?></p>
                    <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                    <p>📍 <strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                    <p>📅 <strong>Date:</strong> <?php echo htmlspecialchars($row['date_reported']); ?></p>
                    <p>👤 <strong>Reported by:</strong> <?php echo htmlspecialchars($row['reporter_name']); ?></p>
                    <p>📞 <strong>Contact:</strong> <?php echo htmlspecialchars($row['contact_info']); ?></p>

                    <div class="card-actions">
                        <?php if ($row['user_email'] === $_SESSION['user_email']): ?>
                            <a href="edit_item.php?id=<?php echo intval($row['id']); ?>"
                               class="btn btn-small btn-primary">Update</a>
                        <?php endif; ?>
                        <?php if ($row['status'] === 'approved'): ?>
                            <a href="update_status.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-small btn-resolve"
                               onclick="return confirm('Mark this item as resolved?');">
                               Mark Resolved
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</main>

</body>
</html>
<?php mysqli_stmt_close($stmt); mysqli_close($conn); ?>
