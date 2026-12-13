<?php
require_once "../config/database.php";
require_once "../config/auth.php";
require_login();

$stmt = $pdo->prepare("SELECT i.*, c.name AS category_name FROM items i JOIN categories c ON i.category_id=c.category_id WHERE i.owner_id=? ORDER BY i.created_at DESC");
$stmt->execute([current_user_id()]);
$items = $stmt->fetchAll();

$page_title = "My Items";
require "../config/header.php";
?>
<section class="section-head">
    <div><h1>My resources</h1><p class="muted">Resources you have listed on CampusShare.</p></div>
    <a class="btn primary" href="create.php">+ Add Resource</a>
</section>
<div class="card-grid">
<?php foreach ($items as $item): ?>
    <article class="item-card">
        <div class="item-top"><span class="tag"><?= htmlspecialchars($item["category_name"]) ?></span><span><?= htmlspecialchars($item["status"]) ?></span></div>
        <h3><?= htmlspecialchars($item["name"]) ?></h3>
        <p><?= htmlspecialchars($item["description"]) ?></p>
        <div class="meta"><span>Available: <?= (int)$item["available_quantity"] ?></span><span>Total: <?= (int)$item["quantity"] ?></span></div>
        <a class="btn full" href="../items/view.php?id=<?= $item['item_id'] ?>">View</a>
    </article>
<?php endforeach; ?>
</div>
<?php require "../config/footer.php"; ?>