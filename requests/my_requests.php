<?php
require_once "../config/database.php";
require_once "../config/auth.php";
require_login();

$stmt = $pdo->prepare("SELECT br.*, i.name AS item_name, u.name AS owner_name
                       FROM borrow_requests br
                       JOIN items i ON br.item_id=i.item_id
                       JOIN users u ON i.owner_id=u.user_id
                       WHERE br.borrower_id=? ORDER BY br.created_at DESC");
$stmt->execute([current_user_id()]);
$requests = $stmt->fetchAll();

$page_title = "My Requests";
require "../config/header.php";
?>
<section class="section-head"><div><h1>My requests</h1><p class="muted">Track resources you asked to borrow.</p></div></section>
<div class="table-wrap">
<table>
<thead><tr><th>Resource</th><th>Owner</th><th>Dates</th><th>Status</th></tr></thead>
<tbody>
<?php foreach ($requests as $r): ?>
<tr>
    <td><?= htmlspecialchars($r["item_name"]) ?></td>
    <td><?= htmlspecialchars($r["owner_name"]) ?></td>
    <td><?= htmlspecialchars($r["requested_from"]) ?> → <?= htmlspecialchars($r["requested_until"]) ?></td>
    <td><span class="status <?= strtolower($r["status"]) ?>"><?= htmlspecialchars($r["status"]) ?></span></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php require "../config/footer.php"; ?>