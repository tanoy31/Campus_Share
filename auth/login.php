<?php
require_once "../config/database.php";
require_once "../config/auth.php";

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: ../index.php");
        exit;
    }
    $error = "Invalid email or password.";
}

$page_title = "Login";
require "../config/header.php";
?>
<section class="auth-card">
    <h1>Welcome back</h1>
    <p class="muted">Sign in to manage your shared resources.</p>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" class="form-grid">
        <label>Email<input type="email" name="email" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="btn primary" type="submit">Login</button>
    </form>
    <p class="small">New here? <a href="register.php">Create an account</a></p>
</section>
<?php require "../config/footer.php"; ?>