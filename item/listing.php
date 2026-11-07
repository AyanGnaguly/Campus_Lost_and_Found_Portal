<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: ../student/login.php?error=Please log in first");
    exit();
}

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$sort   = (isset($_GET['sort']) && $_GET['sort'] === 'desc') ? 'desc' : 'asc';

$orderDir = ($sort === 'desc') ? 'DESC' : 'ASC';

$sql = "select * from items where status in ('approved','resolved')";

if ($search !== '') {
    $sql .= " and (item_name like ? or category like ? or location like ? or description like ? or type like ?)";
}
$sql .= " order by item_name $orderDir";

$stmt = mysqli_prepare($conn, $sql);
if ($search !== '') {
    $like = '%' . $search . '%';
    mysqli_stmt_bind_param($stmt, "sssss", $like, $like, $like, $like, $like);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}
$total = count($items);

$initials = strtoupper(substr($_SESSION['user_name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Listing - Campus Lost & Found</title>
<link rel="stylesheet" href="../css/dashboard.css">
<style>
.result-count { color: var(--text-muted); font-size: .88rem; margin: -8px 0 12px; }

.table-wrap {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow-sm);
    overflow-x: auto;
    margin-bottom: 44px;
}

.listing-table { width: 100%; border-collapse: collapse; font-size: .9rem; min-width: 900px; }

.listing-table th {
    text-align: left;
    padding: 14px 16px;
    background: var(--brand-100);
    color: var(--brand-800);
    font-size: .76rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
}

.listing-table td {
    padding: 12px 16px;
    border-top: 1px solid var(--border);
    color: #3e514e;
    vertical-align: middle;
}

.listing-table tbody tr:hover { background: #f8fcfb; }
.listing-table .row-resolved { opacity: .65; }
.listing-table .cell-name { font-weight: 700; color: var(--brand-700); }

.th-sort { color: inherit; text-decoration: none; }
.th-sort:hover { color: var(--brand-500); }
.th-sort .arrow { font-size: .7rem; margin-left: 4px; }

.table-thumb {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 8px;
    background: var(--bg);
    display: block;
}
.table-thumb.no-photo {
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
    border: 1px dashed var(--border);
}

.status-pill { padding: 4px 10px; border-radius: 20px; font-size: .75rem; font-weight: 700; white-space: nowrap; }
.status-pill.approved { background: var(--brand-100); color: var(--brand-700); }
.status-pill.resolved { background: var(--success-bg); color: var(--success); }

.table-empty { text-align: center; padding: 48px 16px !important; color: var(--text-muted) !important; }
</style>
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="brand-mark"><span class="logo-dot"></span> Campus Lost &amp; Found</div>
        <div class="user-chip">
            <span class="avatar"><?php echo htmlspecialchars($initials); ?></span>
            <span class="greeting">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        </div>
        <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
        <a href="report.php" class="btn btn-primary">+ Report an Item</a>
        <a href="../student/logout.php" class="btn btn-secondary">Logout</a>
    </div>
</header>

<main class="container">

    <div class="page-heading">
        <div>
            <h1>All items listing</h1>
            <p>Search and sort every lost and found item in one table.</p>
        </div>
    </div>

    <!-- Search + Sort -->
    <form method="GET" action="listing.php" class="filter-bar">
        <input type="text" name="q" placeholder="Search by item name, category, location, lost / found..."
               value="<?php echo htmlspecialchars($search); ?>">

        <select name="sort" onchange="this.form.submit()">
            <option value="asc"  <?php echo $sort === 'asc'  ? 'selected' : ''; ?>>Product name: A → Z</option>
            <option value="desc" <?php echo $sort === 'desc' ? 'selected' : ''; ?>>Product name: Z → A</option>
        </select>

        <button type="submit" class="btn btn-primary">Search</button>
        <?php if ($search !== ''): ?>
            <a href="listing.php?sort=<?php echo $sort; ?>" class="btn btn-clear">Clear</a>
        <?php endif; ?>
    </form>

    <p class="result-count">
        Showing <strong><?php echo $total; ?></strong> item<?php echo $total === 1 ? '' : 's'; ?>
        <?php if ($search !== ''): ?> for “<?php echo htmlspecialchars($search); ?>”<?php endif; ?>
    </p>

    <div class="table-wrap">
        <table class="listing-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>
                        <a class="th-sort" href="listing.php?q=<?php echo urlencode($search); ?>&sort=<?php echo $sort === 'asc' ? 'desc' : 'asc'; ?>">
                            Item Name <span class="arrow"><?php echo $sort === 'asc' ? '▲' : '▼'; ?></span>
                        </a>
                    </th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Reported By</th>
                    <th>Contact</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($total === 0): ?>
                <tr><td colspan="10" class="table-empty">
                    <?php echo $search !== '' ? 'No items match your search.' : 'No items have been reported yet.'; ?>
                </td></tr>
            <?php else: ?>
                <?php foreach ($items as $i => $row): ?>
                <tr class="<?php echo $row['status'] === 'resolved' ? 'row-resolved' : ''; ?>">
                    <td><?php echo $i + 1; ?></td>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="table-thumb" alt="Item photo">
                        <?php else: ?>
                            <span class="table-thumb no-photo">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="cell-name"><?php echo htmlspecialchars($row['item_name']); ?></td>
                    <td><span class="badge badge-<?php echo $row['type']; ?>"><?php echo strtoupper($row['type']); ?></span></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td><?php echo htmlspecialchars($row['date_reported']); ?></td>
                    <td><?php echo htmlspecialchars($row['reporter_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['contact_info']); ?></td>
                    <td>
                        <?php if ($row['status'] === 'resolved'): ?>
                            <span class="status-pill resolved">✔ Resolved</span>
                        <?php else: ?>
                            <span class="status-pill approved">Approved</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>

<footer class="site-footer">
    <p>Campus Lost & Found Portal</p>
</footer>

</body>
</html>
<?php mysqli_stmt_close($stmt); mysqli_close($conn); ?>
