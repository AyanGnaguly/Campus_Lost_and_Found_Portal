<?php
session_start();
include "../config.php";

$admin = "SELECT * FROM admin";
$r1 = mysqli_query($conn, $admin);
$adminCount = mysqli_num_rows($r1);

$item = "SELECT * FROM items";
$r2 = mysqli_query($conn, $item);
$itemRows = [];
$resolvedCount = 0;
$pendingRows = [];
while ($row = mysqli_fetch_assoc($r2)) {
    $itemRows[] = $row;
    if ($row['status'] === 'resolved') $resolvedCount++;
    if ($row['status'] === 'pending')  $pendingRows[] = $row;
}
$pendingCount = count($pendingRows);
$itemCount = count($itemRows);

$reg = "SELECT * FROM reg";
$r3 = mysqli_query($conn, $reg);
$regCount = mysqli_num_rows($r3);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Campus Lost & Found</title>
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .admin-topbar .topbar-right { display:flex; align-items:center; gap:10px; }
        .admin-topbar .logout-btn {
            display:inline-block;
            font-size:12.5px; font-weight:700; letter-spacing:.3px; text-transform:uppercase;
            text-decoration:none; color:#0b3a37; background:#fff;
            padding:6px 15px; border-radius:20px;
            transition:transform .15s ease, box-shadow .15s ease;
        }
        .admin-topbar .logout-btn:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(0,0,0,.2); }
        .pending-thumb { width:52px !important; height:52px !important; max-width:52px; object-fit:cover; border-radius:8px; display:block; background:#f2f8f7; }
        table a[href*="item_status"] button { background:#189a63; }
        table a[href*="item_status"][href*="reject"] button { background:#e0453f; }
        .flash { background:#e9f9f0; color:#189a63; border:1px solid #bdead2; padding:10px 14px; border-radius:8px; font-weight:600; font-size:.85rem; margin-bottom:14px; }
        .pill-pending  { background:#fff3de; color:#a5680a; }
        .pill-approved { background:#dcf5f1; color:#0f766e; }
        .pill-resolved { background:#e9f9f0; color:#189a63; }
        .pill-rejected { background:#fdecea; color:#e0453f; }
    </style>
</head>

<body>

<header class="admin-topbar">
    <div class="container">
        <div class="brand-mark"><span class="logo-dot"></span> Campus Lost &amp; Found</div>
        <div class="topbar-right">
            <span class="tag">Admin Dashboard</span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</header>

<div class="stats-row">
    <div class="stat-card">
        <span class="stat-icon">🛡️</span>
        <div><div class="stat-value"><?php echo $adminCount; ?></div><div class="stat-label">Admins</div></div>
    </div>
    <div class="stat-card accent">
        <span class="stat-icon">👥</span>
        <div><div class="stat-value"><?php echo $regCount; ?></div><div class="stat-label">Registered Users</div></div>
    </div>
    <div class="stat-card">
        <span class="stat-icon">📋</span>
        <div><div class="stat-value"><?php echo $itemCount; ?></div><div class="stat-label">Total Items</div></div>
    </div>
    <div class="stat-card pending">
        <span class="stat-icon">⏳</span>
        <div><div class="stat-value"><?php echo $pendingCount; ?></div><div class="stat-label">Pending Approval</div></div>
    </div>
    <div class="stat-card success">
        <span class="stat-icon">✅</span>
        <div><div class="stat-value"><?php echo $resolvedCount; ?></div><div class="stat-label">Resolved</div></div>
    </div>
</div>

<nav class="admin-subnav">
    <div class="container">
        <a href="#pending">Pending Approvals</a>
        <a href="#admins">Admins</a>
        <a href="#users">Registered Users</a>
        <a href="#items">Items</a>
    </div>
</nav>

<section class="admin-panel" id="pending">
    <div class="panel-card">
        <h2>Pending Approvals <span class="panel-count"><?php echo $pendingCount; ?></span></h2>
        <p class="panel-sub">New lost / found reports. Approve to publish on the student dashboard, or reject to decline.</p>

        <?php if (isset($_GET['item']) && $_GET['item'] === 'approved'): ?>
            <div class="flash">✅ Item approved — it is now visible on the dashboard.</div>
        <?php elseif (isset($_GET['item']) && $_GET['item'] === 'rejected'): ?>
            <div class="flash">❌ Item rejected.</div>
        <?php endif; ?>

        <?php if ($pendingCount === 0): ?>
            <p class="panel-sub">🎉 Nothing waiting — all reports have been reviewed.</p>
        <?php else: ?>
        <table>
        <tr>
            <th>Action</th>
            <th>Photo</th>
            <th>Type</th>
            <th>Item Name</th>
            <th>Category</th>
            <th>Description</th>
            <th>Location</th>
            <th>Date</th>
            <th>Reported By</th>
            <th>Contact</th>
            <th>ID</th>
        </tr>
        <?php foreach ($pendingRows as $p): ?>
        <tr>
            <td>
                <a href="item_status.php?action=approve&id=<?php echo intval($p['id']); ?>"
                   onclick="return confirm('Approve this item and publish it on the dashboard?');"><button>Approve</button></a>
                <a href="item_status.php?action=reject&id=<?php echo intval($p['id']); ?>"
                   onclick="return confirm('Reject this item?');"><button>Reject</button></a>
            </td>
            <td>
                <?php if ($p['image']): ?>
                    <img class="pending-thumb" src="../item/uploads/<?php echo htmlspecialchars($p['image']); ?>" alt="Item photo">
                <?php else: ?>—<?php endif; ?>
            </td>
            <td><span class="pill pill-<?php echo htmlspecialchars($p['type']); ?>"><?php echo htmlspecialchars($p['type']); ?></span></td>
            <td><?php echo htmlspecialchars($p['item_name']); ?></td>
            <td><?php echo htmlspecialchars($p['category']); ?></td>
            <td><?php echo htmlspecialchars($p['description']); ?></td>
            <td><?php echo htmlspecialchars($p['location']); ?></td>
            <td><?php echo htmlspecialchars($p['date_reported']); ?></td>
            <td><?php echo htmlspecialchars($p['reporter_name']); ?></td>
            <td><?php echo htmlspecialchars($p['contact_info']); ?></td>
            <td><?php echo intval($p['id']); ?></td>
        </tr>
        <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</section>

<section class="admin-panel" id="admins">
    <div class="panel-card">
        <h2>Admin Accounts <span class="panel-count"><?php echo $adminCount; ?></span></h2>
        <p class="panel-sub">Only admin access to this portal.</p>
        <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php
        mysqli_data_seek($r1, 0);
        while ($row1 = mysqli_fetch_assoc($r1)) {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row1['Name']); ?></td>
            <td><?php echo htmlspecialchars($row1['Email']); ?></td>
            <td>
                <a href="adminupdate.php?Name=<?php echo urlencode($row1['Name']); $_SESSION['Email']=$row1['Email']; ?>">
                    <button>Update</button>
                </a>
                <a href="delete.php?action=admin&email=<?php echo urlencode($row1['Email']); ?>"
                   onclick="return confirm('Are you sure you want to delete this record?');">
                    <button style="background:var(--danger)">Delete</button>
                </a>
            </td>
        </tr>
        <?php
        }
        ?>
        </table>
    </div>
</section>

<section class="admin-panel" id="users">
    <div class="panel-card">
        <h2>Registered Users <span class="panel-count"><?php echo $regCount; ?></span></h2>
        <p class="panel-sub">Students who have created an account.</p>
        <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Action</th>
        </tr>
        <?php
        mysqli_data_seek($r3, 0);
        while ($row3 = mysqli_fetch_assoc($r3)) {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row3['name']); ?></td>
            <td><?php echo htmlspecialchars($row3['email']); ?></td>
            <td><?php echo htmlspecialchars($row3['password']); ?></td>
            <td>
                <a href="delete.php?action=reg&email=<?php echo urlencode($row3['email']); ?>"
                   onclick="return confirm('Are you sure you want to delete this record?');">
                    <button style="background:var(--danger)">Delete</button>
                </a>
            </td>
        </tr>
        <?php
        }
        ?>
        </table>
    </div>
</section>

<section class="admin-panel" id="items">
    <div class="panel-card">
        <h2>Items <span class="panel-count"><?php echo $itemCount; ?></span></h2>
        <p class="panel-sub">Every lost or found report submitted by students.</p>
        <table>
        <tr>
                <th>ID</th>
                <th>Type</th>
                <th>User Email</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Description</th>
                <th>Location</th>
                <th>Date Reported</th>
                <th>Reporter Name</th>
                <th>Contact Info</th>
                <th>Image</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>
        </tr>
        <?php
        foreach ($itemRows as $row2) {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row2['id']); ?></td>
            <td><span class="pill pill-<?php echo htmlspecialchars($row2['type']); ?>"><?php echo htmlspecialchars($row2['type']); ?></span></td>
            <td><?php echo htmlspecialchars($row2['user_email']); ?></td>
            <td><?php echo htmlspecialchars($row2['item_name']); ?></td>
            <td><?php echo htmlspecialchars($row2['category']); ?></td>
            <td><?php echo htmlspecialchars($row2['description']); ?></td>
            <td><?php echo htmlspecialchars($row2['location']); ?></td>
            <td><?php echo htmlspecialchars($row2['date_reported']); ?></td>
            <td><?php echo htmlspecialchars($row2['reporter_name']); ?></td>
            <td><?php echo htmlspecialchars($row2['contact_info']); ?></td>
            <td><?php echo $row2['image'] ? htmlspecialchars($row2['image']) : 'NULL'; ?></td>
            <td><span class="pill pill-<?php echo htmlspecialchars($row2['status']); ?>"><?php echo htmlspecialchars($row2['status']); ?></span></td>
            <td><?php echo htmlspecialchars($row2['created_at']); ?></td>
            <td>
                <a href="delete.php?action=item&id=<?php echo intval($row2['id']); ?>"
                   onclick="return confirm('Are you sure you want to delete this record?');">
                    <button style="background:var(--danger)">Delete</button>
                </a>
            </td>
        </tr>
        <?php
        }
        ?>
        </table>
    </div>
</section>

</body>
</html>
