<?php
require_once "../config/database.php";
require_once "../config/auth.php";
require_login();

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $category_id = (int)($_POST["category_id"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $condition = trim($_POST["condition"] ?? "");
    $quantity = max(1, (int)($_POST["quantity"] ?? 1));
    $location = trim($_POST["location"] ?? "");
    $max_days = max(1, (int)($_POST["max_borrow_days"] ?? 7));

    if (!$name || !$category_id || !$description || !$condition || !$location) {
        $errors[] = "Please complete all fields.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO items
            (owner_id, category_id, name, description, item_condition, quantity, available_quantity, location, max_borrow_days)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([current_user_id(), $category_id, $name, $description, $condition, $quantity, $quantity, $location, $max_days]);
        header("Location: my_items.php");
        exit;
    }
}

$page_title = "List a Resource";
require "../config/header.php";
?>
<section class="form-card">
    <h1>List a resource</h1>
    <p class="muted">Add something other students can temporarily borrow.</p>
    <?php foreach ($errors as $error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endforeach; ?>
    <form method="post" class="form-grid two">
        <label>Resource name<input name="name" required placeholder="Arduino Uno"></label>
        <label>Category
            <select name="category_id" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $cat): ?><option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['name']) ?></option><?php endforeach; ?>
            </select>
        </label>
        <label class="wide">Description<textarea name="description" rows="4" required placeholder="Describe what is included..."></textarea></label>
        <label>Condition
            <select name="condition" required>
                <option value="">Select</option><option>Excellent</option><option>Good</option><option>Fair</option>
            </select>
        </label>
        <label>Quantity<input type="number" name="quantity" min="1" value="1" required></label>
        <label>Location<input name="location" required placeholder="CSE Building"></label>
        <label>Maximum borrowing days<input type="number" name="max_borrow_days" min="1" value="7" required></label>
        <button class="btn primary" type="submit">Publish Resource</button>
    </form>
</section>
<?php require "../config/footer.php"; ?>