<?php
require_once "../config/database.php";
require_once "../config/auth.php";
require_login();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $request_id = (int)$_POST["request_id"];
    $action = $_POST["action"] ?? "";

    $stmt = $pdo->prepare("SELECT br.*, i.owner_id, i.available_quantity FROM borrow_requests br JOIN items i ON br.item_id=i.item_id WHERE br.request_id=? AND br.status='PENDING'");
    $stmt->execute([$request_id]);
    $r = $stmt->fetch();

    if ($r && $r["owner_id"] == current_user_id()) {
        if ($action === "reject") {
            $pdo->prepare("UPDATE borrow_requests SET status='REJECTED' WHERE request_id=?")->execute([$request_id]);
        } elseif ($action === "approve" && $r["available_quantity"] > 0) {
            try {
                $pdo->beginTransaction();
                $pdo->prepare("UPDATE borrow_requests SET status='APPROVED' WHERE request_id=?")->execute([$request_id]);
                $pdo->prepare("INSERT INTO reservations (request_id, item_id, borrower_id, expires_at) VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 1 DAY))")
                    ->execute([$request_id, $r["item_id"], $r["borrower_id"]]);
                $pdo->prepare("UPDATE items SET available_quantity=available_quantity-1, status=CASE WHEN available_quantity-1=0 THEN 'RESERVED' ELSE 'AVAILABLE' END WHERE item_id=?")
                    ->execute([$r["item_id"]]);
                $pdo->commit();
            } catch (Exception $e) {
                $pdo->rollBack();
            }
        }
    }
}

$stmt = $pdo->prepare("SELECT br.*, i.name AS item_name, u.name AS borrower_name FROM borrow_requests br JOIN items i ON br.item_id=i.item_id JOIN users u ON br.borrower_id=u.user_id WHERE i.owner_id=? ORDER BY br.created_at DESC");
$stmt->execute([current_user_id()]);
$requests = $stmt->fetchAll();

$page_title = "Incoming Requests";
require "../config/header.php";
?>
<section class="section-head"><div><h1>Incoming requests</h1><p class="muted">Approve or reject requests for your resources.</p></div></section>
<div class="table-wrap">
<table>
<thead><tr><th>Resource</th><th>Student</th><th>Requested dates</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<?php foreach ($requests as $r): ?>
<tr>
<td><?= htmlspecialchars($r["item_name"]) ?></td>
<td><?= htmlspecialchars($r["borrower_name"]) ?></td>
<td><?= htmlspecialchars($r["requested_from"]) ?> → <?= htmlspecialchars($r["requested_until"]) ?></td>
<td><span class="status <?= strtolower($r["status"]) ?>"><?= htmlspecialchars($r["status"]) ?></span></td>
<td>
<?php if ($r["status"] === "PENDING"): ?>
<form method="post" class="inline">
<input type="hidden" name="request_id" value="<?= $r["request_id"] ?>">
<button class="mini-btn approve" name="action" value="approve">Approve</button>
<button class="mini-btn reject" name="action" value="reject">Reject</button>
</form>
<?php elseif ($r["status"] === "APPROVED"): ?>
<?php
    $rs = $pdo->prepare("SELECT reservation_id FROM reservations WHERE request_id=? AND status='ACTIVE'");
    $rs->execute([$r["request_id"]]);
    $reservation = $rs->fetch();
?>
<?php if ($reservation): ?>
<a class="mini-btn approve" href="../loans/handover.php?id=<?= $reservation['reservation_id'] ?>">Confirm Handover</a>
<?php endif; ?>
<?php else: ?>—<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php require "../config/footer.php"; ?>