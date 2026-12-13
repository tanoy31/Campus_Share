<?php
require_once "../config/database.php";
require_once "../config/auth.php";
require_login();

$loan_id = (int)($_GET["id"] ?? $_POST["loan_id"] ?? 0);

$stmt = $pdo->prepare("SELECT l.*, i.name AS item_name FROM loans l JOIN items i ON l.item_id=i.item_id WHERE l.loan_id=? AND l.status IN ('ACTIVE','OVERDUE')");
$stmt->execute([$loan_id]);
$loan = $stmt->fetch();

if (!$loan || ($loan["borrower_id"] != current_user_id() && $loan["owner_id"] != current_user_id())) {
    exit("Loan not found or you are not authorized.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $pdo->beginTransaction();

        $pdo->prepare("UPDATE loans SET status='RETURNED', returned_at=NOW() WHERE loan_id=?")
            ->execute([$loan_id]);

        $pdo->prepare("UPDATE items SET available_quantity=available_quantity+1, status='AVAILABLE' WHERE item_id=?")
            ->execute([$loan["item_id"]]);

        $pdo->commit();
        header("Location: my_loans.php");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        exit("Could not complete the return.");
    }
}

$page_title = "Return Resource";
require "../config/header.php";
?>
<section class="form-card narrow">
    <span class="tag">Return</span>
    <h1>Confirm resource return</h1>
    <p class="muted">Use this after the item has physically been returned.</p>
    <div class="detail-list">
        <div><b>Resource</b><span><?= htmlspecialchars($loan["item_name"]) ?></span></div>
        <div><b>Due</b><span><?= htmlspecialchars($loan["due_at"]) ?></span></div>
    </div>
    <form method="post">
        <input type="hidden" name="loan_id" value="<?= $loan_id ?>">
        <button class="btn primary" type="submit">Confirm Return</button>
        <a class="btn" href="my_loans.php">Cancel</a>
    </form>
</section>
<?php require "../config/footer.php"; ?>