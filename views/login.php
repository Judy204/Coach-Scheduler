<?php
require_once __DIR__ . '/../controller/auth.php';
$hash = getenv('COACH_ADMIN_PASSWORD_HASH');
$configured = is_string($hash) && $hash !== '' && password_get_info($hash)['algoName'] !== 'unknown';
if (!empty($_SESSION['admin_authenticated'])) {
    header('Location: index.php', true, 303);
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $password = $_POST['password'] ?? null;
    if ($configured && is_string($password) && password_verify($password, $hash)) {
        session_regenerate_id(true);
        $_SESSION = ['admin_authenticated' => true];
        csrfToken();
        header('Location: index.php', true, 303);
        exit;
    }
    $error = 'Sign-in failed.';
}
$pageTitle = 'Administrator sign-in';
require __DIR__ . '/partials/header.php';
?>
<div class="card">
    <h2>Administrator sign-in</h2>
    <?php if (!$configured): ?><p>Administrator sign-in is not configured.</p><?php endif; ?>
    <?php if ($error): ?><p class="msg-error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <form action="login.php" method="post">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
        <button type="submit">Sign in</button>
    </form>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
