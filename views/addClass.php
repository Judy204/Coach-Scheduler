<?php
require_once __DIR__ . "/../controller/initSession.php";

function validClassDateTime($day, $time) {
    if (!is_string($day) || !is_string($time)
        || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $day, $parts)
        || !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
        return false;
    }
    return (bool)preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/D', $time);
}

$message = null;
if (isset($_POST['submitClass'])) {
    if (!validClassDateTime($_POST['classDay'] ?? null, $_POST['classTime'] ?? null)) {
        $message = ["error", "Please enter a valid date and time."];
    } elseif (!empty($_POST['classID']) && !empty($_POST['className']) && !empty($_POST['classDay']) && !empty($_POST['classTime'])) {
        if ($cont->getClassById($_POST['classID']) !== null) {
            $message = ["error", "A class with ID '{$_POST['classID']}' already exists."];
        } else {
            $cont->addClass($_POST);
            $message = ["success", "Class added successfully."];
        }
    } else {
        $message = ["error", "Please fill in all fields."];
    }
}

$pageTitle = "Add a Class";
require __DIR__ . "/partials/header.php";
?>
    <div class="card">
        <h2>Add a Class</h2>

        <?php if ($message): ?>
            <div class="msg-<?php echo $message[0]; ?>"><?php echo htmlspecialchars($message[1]); ?></div>
        <?php endif; ?>

        <form action="addClass.php" method="post">
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
            <label for="classID">Class ID</label>
            <input type="text" id="classID" name="classID" required>

            <label for="className">Class Name</label>
            <input type="text" id="className" name="className" required>

            <label for="classDay">Class Day</label>
            <input type="date" id="classDay" name="classDay" required>

            <label for="classTime">Class Time</label>
            <input type="time" id="classTime" name="classTime" required>

            <input type="submit" name="submitClass" value="Add Class">
        </form>
    </div>
<?php require __DIR__ . "/partials/footer.php"; ?>
