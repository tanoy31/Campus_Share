<?php
require_once "../config/database.php";
require_once "../config/auth.php";
require_login();

$item_id = (int)($_GET["item_id"] ?? $_POST["item_id"] ?? 0);
$stmt = $pdo->prepare("SELECT i.*, u.name AS owner_name FROM items i JOIN users u ON i.owner_id=u.user_id WHERE i.item_id=?");
$stmt->execute([$item_id]);
$item = $stmt->fetch();

if (!$item) exit("Item not found.");
if ($item["owner_id"] == current_user_id()) exit("You cannot request your own item.");
if ($item["available_quantity"] < 1) exit("This item is currently unavailable.");

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $from = $_POST["requested_from"] ?? "";
    $until = $_POST["requested_until"] ?? "";
    $purpose = trim($_POST["purpose"] ?? "");

    $stmt = $pdo->prepare("SELECT request_id FROM borrow_requests WHERE item_id=? AND borrower_id=? AND status IN ('PENDING','APPROVED')");
    $stmt->execute([$item_id, current_user_id()]);
    if ($stmt->fetch()) {
        $error = "You already have an active request for this item.";
    } elseif (!$from || !$until || !$purpose || $until < $from) {
        $error = "Enter valid dates and a purpose.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO borrow_requests (item_id, borrower_id, requested_from, requested_until, purpose) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$item_id, current_user_id(), $from, $until, $purpose]);
        header("Location: my_requests.php");
        exit;
    }
}

$page_title = "Request Resource";
require "../config/header.php";
?>
<section class="form-card narrow">
    <span class="tag">Request</span>
    <h1><?= htmlspecialchars($item["name"]) ?></h1>
    <p class="muted">Owner: <?= htmlspecialchars($item["owner_name"]) ?></p>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" class="form-grid">
        <input type="hidden" name="item_id" value="<?= $item_id ?>">
        <label>Borrow from<input type="date" name="requested_from" required></label>
        <label>Expected return<input type="date" name="requested_until" required></label>
        <label>Purpose<textarea name="purpose" rows="4" required placeholder="e.g. Need it for a DBMS lab project"></textarea></label>
        <button class="btn primary" type="submit">Send Request</button>
    </form>
</section>
<?php require "../config/footer.php"; ?>