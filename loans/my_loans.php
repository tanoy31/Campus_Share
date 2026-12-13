<?php
require_once "../config/database.php";
require_once "../config/auth.php";
require_login();

$stmt = $pdo->prepare("SELECT l.*, i.name AS item_name, u.name AS owner_name
                       FROM loans l JOIN items i ON l.item_id=i.item_id JOIN users u ON l.owner_id=u.user_id
                       WHERE l.borrower_id=? ORDER BY l.borrowed_at DESC");
$stmt->execute([current_user_id()]);
$loans = $stmt->fetchAll();

$page_title = "My Loans";
require "../config/header.php";
?>
<section class="section-head"><div><h1>My loans</h1><p class="muted">Your current and past borrowing history.</p></div></section>
<div class="table-wrap">
<table>
<thead><tr><th>Resource</th><th>Owner</th><th>Borrowed</th><th>Due</th><th>Status</th></tr></thead>
<tbody>
<?php foreach ($loans as $l): ?>
<tr>
<td><?= htmlspecialchars($l["item_name"]) ?></td>
<td><?= htmlspecialchars($l["owner_name"]) ?></td>
<td><?= htmlspecialchars($l["borrowed_at"]) ?></td>
<td><?= htmlspecialchars($l["due_at"]) ?></td>
<td>
<span class="status <?= strtolower($l["status"]) ?>"><?= htmlspecialchars($l["status"]) ?></span>
<?php if (in_array($l["status"], ["ACTIVE","OVERDUE"])): ?>
<a class="mini-btn approve" href="return.php?id=<?= $l['loan_id'] ?>">Return</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php require "../config/footer.php"; ?>