<?php
require_once "../config/database.php";
require_once "../config/auth.php";

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT i.*, c.name AS category_name, u.name AS owner_name, u.user_id AS owner_id
                       FROM items i JOIN categories c ON i.category_id=c.category_id
                       JOIN users u ON i.owner_id=u.user_id WHERE i.item_id=?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) { exit("Item not found."); }

$page_title = $item["name"];
require "../config/header.php";
?>
<section class="detail">
    <div class="detail-visual">CS</div>
    <div class="detail-content">
        <span class="tag"><?= htmlspecialchars($item["category_name"]) ?></span>
        <h1><?= htmlspecialchars($item["name"]) ?></h1>
        <p class="lead"><?= htmlspecialchars($item["description"]) ?></p>

        <div class="detail-list">
            <div><b>Condition</b><span><?= htmlspecialchars($item["item_condition"]) ?></span></div>
            <div><b>Location</b><span><?= htmlspecialchars($item["location"]) ?></span></div>
            <div><b>Available</b><span><?= (int)$item["available_quantity"] ?> / <?= (int)$item["quantity"] ?></span></div>
            <div><b>Maximum days</b><span><?= (int)$item["max_borrow_days"] ?></span></div>
            <div><b>Owner</b><span><?= htmlspecialchars($item["owner_name"]) ?></span></div>
        </div>

        <?php if (!isset($_SESSION["user_id"])): ?>
            <a class="btn primary" href="../auth/login.php">Login to Request</a>
        <?php elseif ($_SESSION["user_id"] == $item["owner_id"]): ?>
            <a class="btn" href="my_items.php">Manage My Items</a>
        <?php elseif ($item["available_quantity"] > 0 && $item["status"] === "AVAILABLE"): ?>
            <a class="btn primary" href="../requests/create.php?item_id=<?= $item["item_id"] ?>">Request to Borrow</a>
        <?php else: ?>
            <span class="btn disabled">Currently Unavailable</span>
        <?php endif; ?>
    </div>
</section>
<?php require "../config/footer.php"; ?>