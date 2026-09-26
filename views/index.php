<?php
require_once __DIR__ . "/../controller/initSession.php";
$pageTitle = "Menu";
require __DIR__ . "/partials/header.php";
?>
    <div class="card">
        <h2>What would you like to do?</h2>
        <div class="menu-grid">
            <a href="addClass.php">➕ Add a Class</a>
            <a href="addCoach.php">🧑‍🏫 Add a Coach</a>
            <a href="assignCoach.php">🔗 Assign Coach to Class</a>
            <a href="classesByCoach.php">📋 Classes by Coach</a>
            <a href="allClasses.php">📅 All Classes</a>
            <a href="deleteClass.php">🗑️ Delete a Class</a>
        </div>
    </div>
<?php require __DIR__ . "/partials/footer.php"; ?>
