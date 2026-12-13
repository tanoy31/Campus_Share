<?php
require_once "../config/database.php";
require_once "../config/auth.php";

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $student_id = trim($_POST["student_id"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || $student_id === "" || $email === "" || $department === "" || $password === "") {
        $errors[] = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? OR student_id = ?");
        $stmt->execute([$email, $student_id]);
        if ($stmt->fetch()) {
            $errors[] = "Email or student ID is already registered.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (name, student_id, email, department, password_hash) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $student_id, $email, $department, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            header("Location: ../index.php");
            exit;
        }
    }
}

$page_title = "Create Account";
require "../config/header.php";
?>
<section class="auth-card">
    <h1>Create your CampusShare account</h1>
    <p class="muted">Join your campus resource-sharing community.</p>

    <?php foreach ($errors as $error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>

    <form method="post" class="form-grid">
        <label>Full Name<input name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required></label>
        <label>Student ID<input name="student_id" value="<?= htmlspecialchars($_POST['student_id'] ?? '') ?>" required></label>
        <label>Email<input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></label>
        <label>Department<input name="department" value="<?= htmlspecialchars($_POST['department'] ?? '') ?>" placeholder="CSE" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="btn primary" type="submit">Create Account</button>
    </form>
    <p class="small">Already registered? <a href="login.php">Login</a></p>
</section>
<?php require "../config/footer.php"; ?>