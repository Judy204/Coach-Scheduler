<?php
// $pageTitle should be set by the including view before this partial loads.
if (!isset($pageTitle)) { $pageTitle = "Coach Scheduler"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> · Coach Scheduler</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header class="app-header">
    <h1>🎯 Coach Scheduler</h1>
</header>
<?php if (!empty($_SESSION['admin_authenticated'])): ?>
<form action="logout.php" method="post">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
    <button type="submit">Sign out</button>
</form>
<?php endif; ?>
<div class="container">
