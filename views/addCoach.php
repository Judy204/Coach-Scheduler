<?php
require_once __DIR__ . "/../controller/initSession.php";

$message = null;
if (isset($_POST['submitCoach'])) {
    if (!empty($_POST['coachID']) && !empty($_POST['coachName']) && !empty($_POST['coachPhone']) && !empty($_POST['coachEmail'])) {
        if ($cont->getCoachById($_POST['coachID']) !== null) {
            $message = ["error", "A coach with ID '{$_POST['coachID']}' already exists."];
        } else {
            $cont->addCoach($_POST);
            $message = ["success", "Coach added successfully."];
        }
    } else {
        $message = ["error", "Please fill in all fields."];
    }
}

$pageTitle = "Add a Coach";
require __DIR__ . "/partials/header.php";
?>
    <div class="card">
        <h2>Add a Coach</h2>

        <?php if ($message): ?>
            <div class="msg-<?php echo $message[0]; ?>"><?php echo htmlspecialchars($message[1]); ?></div>
        <?php endif; ?>

        <form action="addCoach.php" method="post">
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
            <label for="coachID">Coach ID</label>
            <input type="text" id="coachID" name="coachID" required>

            <label for="coachName">Coach Name</label>
            <input type="text" id="coachName" name="coachName" required>

            <label for="coachPhone">Coach Phone</label>
            <input type="text" id="coachPhone" name="coachPhone" required>

            <label for="coachEmail">Coach Email</label>
            <input type="email" id="coachEmail" name="coachEmail" required>

            <input type="submit" name="submitCoach" value="Add Coach">
        </form>
    </div>
<?php require __DIR__ . "/partials/footer.php"; ?>
