<?php
require_once __DIR__ . '/includes/header.php';

// Simple single-admin login form. In production, secure properly.
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // TODO: Replace with real user table and password hashing
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $login_error = 'Invalid username or password';
    }
}
?>
<div class="center-screen">
  <div class="ui-card" style="max-width:420px;width:100%">
    <h2 style="margin-top:0">Admin Sign in</h2>
    <p class="muted small">Sign in to manage SOAs, payments and notifications</p>
    <?php if ($login_error): ?>
        <p style="color:#dc2626;"> <?= htmlspecialchars($login_error) ?></p>
    <?php endif; ?>
    <form method="post" action="" style="margin-top:12px;">
        <div class="form-row">
            <div class="label">Username</div>
            <input class="input" type="text" name="username" required>
        </div>
        <div class="form-row">
            <div class="label">Password</div>
            <input class="input" type="password" name="password" required>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px">
            <button class="btn btn-ghost" type="reset">Cancel</button>
            <button class="btn btn-primary" type="submit">Sign in</button>
        </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php';
