<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();

function is_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wellspring of Grace School Inc.</title>
    <link rel="stylesheet" href="/SOA/assets/css/style.css">
        <!-- Fonts and design tokens -->
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
        <!-- ShadCN-like component styles (CSS-only) -->
        <link rel="stylesheet" href="/SOA/assets/css/shadcn.css">
        <link rel="stylesheet" href="/SOA/assets/css/style.css">
        <?php
        // Allow pages to inject additional CSS by setting $extra_css as an array of hrefs
        if (!empty($extra_css) && is_array($extra_css)) {
            foreach ($extra_css as $css_href) {
                // basic sanitization
                $href = htmlspecialchars($css_href, ENT_QUOTES, 'UTF-8');
                echo "    <link rel=\"stylesheet\" href=\"{$href}\">\n";
            }
        }
        ?>
</head>
<body>
<header>
    <div class="site-nav">
        <div class="brand">
            <a href="/SOA/landing.php" class="brand-link">Wellspring of Grace School Inc.</a>
        </div>
        <nav class="nav-links">
            <a href="/SOA/dashboard.php">Dashboard</a>
            <a href="/SOA/modules/students/index.php">Students</a>
            <a href="/SOA/modules/payments/index.php">Payments</a>
            <a href="/SOA/modules/settings/tuition.php">Tuition Rates</a>
        </nav>
        <div class="nav-actions">
            <?php if (is_logged_in()): ?>
                <a href="/SOA/logout.php" class="btn-ghost small">Logout</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main>
