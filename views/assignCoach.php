<?php
require_once __DIR__ . "/../controller/initSession.php";

$message = null;
if (isset($_POST['submitAssign'])) {
    if (!empty($_POST['coachID']) && !empty($_POST['classID'])) {
        $cont->assignCoachToClass($_POST['coachID'], $_POST['classID']);
        $message = ["success", "Coach assigned successfully."];
    } else {
        $message = ["error", "Please select both a class and a coach."];
    }
}

$unassignedClasses = $cont->getUnassignedClasses();
$coaches = $cont->getAllCoaches();

$pageTitle = "Assign Coach to Class";
require __DIR__ . "/partials/header.php";
?>
    <div class="card">
        <h2>Assign a Coach to a Class</h2>

        <?php if ($message): ?>
            <div class="msg-<?php echo $message[0]; ?>"><?php echo htmlspecialchars($message[1]); ?></div>
        <?php endif; ?>

        <?php if (empty($unassignedClasses)): ?>
            <p>All classes already have a coach assigned. <a class="action-link" href="modifyCoach.php">Modify an existing assignment instead.</a></p>
        <?php elseif (empty($coaches)): ?>
            <p>No coaches exist yet. <a class="action-link" href="addCoach.php">Add one first.</a></p>
        <?php else: ?>
            <form action="assignCoach.php" method="post">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
                <label for="classID">Select Class</label>
                <select id="classID" name="classID">
                    <?php foreach ($unassignedClasses as $class): ?>
                        <option value="<?php echo htmlspecialchars($class->classID); ?>">
                            <?php echo htmlspecialchars($class->classID . " — " . $class->className); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="coachID">Select Coach</label>
                <select id="coachID" name="coachID">
                    <?php foreach ($coaches as $coach): ?>
                        <option value="<?php echo htmlspecialchars($coach->coachID); ?>">
                            <?php echo htmlspecialchars($coach->coachName); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="submit" name="submitAssign" value="Assign Coach">
            </form>
        <?php endif; ?>
    </div>
<?php require __DIR__ . "/partials/footer.php"; ?>
