<?php
require_once __DIR__ . "/../controller/initSession.php";

$message = null;
if (isset($_POST['submitDelete']) && !empty($_POST['classID'])) {
    $class = $cont->getClassById($_POST['classID']);
    if ($class !== null) {
        $cont->deleteClass($_POST['classID']);
        $message = ["success", "Class '{$class->className}' deleted successfully."];
    } else {
        $message = ["error", "Class not found."];
    }
}

$classes = $cont->getAllClasses();

$pageTitle = "Delete a Class";
require __DIR__ . "/partials/header.php";
?>
    <div class="card">
        <h2>Delete a Class</h2>

        <?php if ($message): ?>
            <div class="msg-<?php echo $message[0]; ?>"><?php echo htmlspecialchars($message[1]); ?></div>
        <?php endif; ?>

        <?php if (empty($classes)): ?>
            <p>No classes to delete.</p>
        <?php else: ?>
            <form action="deleteClass.php" method="post">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
                <label for="classID">Select Class</label>
                <select id="classID" name="classID">
                    <?php foreach ($classes as $class): ?>
                        <option value="<?php echo htmlspecialchars($class->classID); ?>">
                            <?php echo htmlspecialchars($class->classID . " — " . $class->className); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="submit" name="submitDelete" value="Delete Class">
            </form>
        <?php endif; ?>
    </div>
<?php require __DIR__ . "/partials/footer.php"; ?>
