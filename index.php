<?php
require_once "config/database.php";
require_once "config/auth.php";

$q = trim($_GET["q"] ?? "");
$category = $_GET["category"] ?? "";

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$sql = "SELECT i.*, c.name AS category_name, u.name AS owner_name
        FROM items i
        JOIN categories c ON i.category_id = c.category_id
        JOIN users u ON i.owner_id = u.user_id
        WHERE i.status = 'AVAILABLE' AND i.available_quantity > 0";
$params = [];

if ($q !== "") {
    $sql .= " AND (i.name LIKE ? OR i.description LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($category !== "") {
    $sql .= " AND i.category_id = ?";
    $params[] = $category;
}
$sql .= " ORDER BY i.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$page_title = "CampusShare";
require "config/header.php";
?>
<section class="hero">
    <div>
        <p class="eyebrow">UNIVERSITY RESOURCE SHARING</p>
        <h1>Borrow what you need.<br><span>Share what you have.</span></h1>
        <p>CampusShare connects students so useful resources don't sit unused.</p>
        <a class="btn primary" href="items/create.php">List a Resource</a>
    </div>
    <div class="hero-card">
        <div class="hero-icon">↗</div>
        <strong>Simple sharing</strong>
        <p>List → Request → Approve → Borrow → Return</p>
    </div>
</section>

<section class="section-head">
    <div>
        <h2>Available resources</h2>
        <p class="muted">Find something useful on campus.</p>
    </div>
</section>

<form class="filters" method="get">
    <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search resources...">
    <select name="category">
        <option value="">All categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['category_id'] ?>" <?= $category == $cat['category_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Search</button>
</form>

<div class="card-grid">
<?php if (!$items): ?>
    <div class="empty">No available resources found.</div>
<?php endif; ?>
<?php foreach ($items as $item): ?>
    <article class="item-card">
        <div class="item-top">
            <span class="tag"><?= htmlspecialchars($item["category_name"]) ?></span>
            <span class="availability">● Available</span>
        </div>
        <h3><?= htmlspecialchars($item["name"]) ?></h3>
        <p><?= htmlspecialchars($item["description"]) ?></p>
        <div class="meta">
            <span>Condition: <?= htmlspecialchars($item["item_condition"]) ?></span>
            <span>Qty: <?= (int)$item["available_quantity"] ?></span>
        </div>
        <div class="owner">Listed by <?= htmlspecialchars($item["owner_name"]) ?></div>
        <a class="btn full" href="items/view.php?id=<?= $item['item_id'] ?>">View Details</a>
    </article>
<?php endforeach; ?>
</div>
<?php require "config/footer.php"; ?>