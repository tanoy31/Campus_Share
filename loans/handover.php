<?php
require_once "../config/database.php";
require_once "../config/auth.php";
require_login();

$reservation_id = (int)($_GET["id"] ?? $_POST["reservation_id"] ?? 0);

$stmt = $pdo->prepare("SELECT r.*, br.requested_until, i.name AS item_name, i.owner_id
                       FROM reservations r
                       JOIN borrow_requests br ON r.request_id=br.request_id
                       JOIN items i ON r.item_id=i.item_id
                       WHERE r.reservation_id=? AND r.status='ACTIVE'");
$stmt->execute([$reservation_id]);
$r = $stmt->fetch();

if (!$r || $r["owner_id"] != current_user_id()) {
    exit("Reservation not found or you are not authorized.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $pdo->beginTransaction();

        $due_at = $r["requested_until"] . " 23:59:59";

        $stmt = $pdo->prepare("INSERT INTO loans
            (reservation_id, item_id, owner_id, borrower_id, due_at)
            VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $reservation_id, $r["item_id"], $r["owner_id"], $r["borrower_id"], $due_at
        ]);

        $pdo->prepare("UPDATE reservations SET status='CONVERTED' WHERE reservation_id=?")
            ->execute([$reservation_id]);

        $pdo->prepare("UPDATE items SET status=CASE WHEN available_quantity=0 THEN 'BORROWED' ELSE 'AVAILABLE' END WHERE item_id=?")
            ->execute([$r["item_id"]]);

        $pdo->commit();
        header("Location: my_loans.php");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        exit("Could not confirm handover.");
    }
}

$page_title = "Confirm Handover";
require "../config/header.php";
?>
<section class="form-card narrow">
    <span class="tag">Handover</span>
    <h1>Confirm item handover</h1>
    <p class="muted">Confirm that the borrower has physically received the resource.</p>
    <div class="detail-list">
        <div><b>Resource</b><span><?= htmlspecialchars($r["item_name"]) ?></span></div>
        <div><b>Due date</b><span><?= htmlspecialchars($r["requested_until"]) ?></span></div>
    </div>
    <form method="post">
        <input type="hidden" name="reservation_id" value="<?= $reservation_id ?>">
        <button class="btn primary" type="submit">Confirm Handover</button>
        <a class="btn" href="../requests/incoming.php">Cancel</a>
    </form>
</section>
<?php require "../config/footer.php"; ?>