<?php
require_once __DIR__ . "/auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? "CampusShare") ?></title>
    <link rel="stylesheet" href="/campusshare/assets/style.css">
</head>
<body>
<header class="navbar">
    <a class="brand" href="/campusshare/index.php">Campus<span>Share</span></a>
    <nav>
        <a href="/campusshare/index.php">Browse</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/campusshare/items/my_items.php">My Items</a>
            <a href="/campusshare/requests/my_requests.php">My Requests</a>
            <a href="/campusshare/requests/incoming.php">Incoming</a>
            <a href="/campusshare/loans/my_loans.php">My Loans</a>
            <a class="nav-btn" href="/campusshare/items/create.php">+ List Item</a>
            <a href="/campusshare/auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="/campusshare/auth/login.php">Login</a>
            <a class="nav-btn" href="/campusshare/auth/register.php">Create Account</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
