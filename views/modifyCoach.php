<?php
require_once __DIR__ . "/../controller/initSession.php";

$message = null;
if (isset($_POST['submitModify']) && !empty($_POST['classID'])) {
    $newCoachID = $_POST['newCoachID'] ?? "";
    if ($newCoachID === "") {
        $cont->unassignCoachFromClass($_POST['classID']);
        $message = ["success", "Coach removed from class."];
    } else {
        $cont->assignCoachToClass($newCoachID, $_POST['classID']);
        $message = ["success", "Coach updated successfully."];
    }
}

$classes = array_filter($cont->getAllClasses(), function ($c) { return $c->hasCoach(); });
$coaches = $cont->getAllCoaches();
$selectedClassID = $_POST['classID'] ?? $_GET['classID'] ?? null;
$selectedClass = $selectedClassID ? $cont->getClassById($selectedClassID) : null;

$pageTitle = "Modify Coach for a Class";
require __DIR__ . "/partials/header.php";
?>
    <div class="card">
        <h2>Modify Coach for a Class</h2>

        <?php if ($message): ?>
            <div class="msg-<?php echo $message[0]; ?>"><?php echo htmlspecialchars($message[1]); ?></div>
        <?php endif; ?>

        <?php if (empty($classes)): ?>
            <p>No classes currently have a coach assigned.</p>
        <?php else: ?>
            <form action="modifyCoach.php" method="get">
                <label for="classID">Select Class</label>
                <select id="classID" name="classID" onchange="this.form.submit()">
                    <option value="">— choose —</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?php echo htmlspecialchars($class->classID); ?>"
                            <?php echo ($selectedClassID == $class->classID) ? "selected" : ""; ?>>
                            <?php echo htmlspecialchars($class->classID . " — " . $class->className); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <?php if ($selectedClass && $selectedClass->hasCoach()): ?>
                <?php $currentCoach = $cont->getCoachById($selectedClass->coachID); ?>
                <p>Current coach: <strong><?php echo htmlspecialchars($currentCoach->coachName ?? "Unknown"); ?></strong></p>

                <form action="modifyCoach.php" method="post">
                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrfToken()); ?>">
                    <input type="hidden" name="classID" value="<?php echo htmlspecialchars($selectedClass->classID); ?>">
                    <label for="newCoachID">New Coach</label>
                    <select id="newCoachID" name="newCoachID">
                        <option value="">-- remove coach --</option>
                        <?php foreach ($coaches as $coach): ?>
                            <option value="<?php echo htmlspecialchars($coach->coachID); ?>"
                                <?php echo ($coach->coachID == $selectedClass->coachID) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($coach->coachName); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="submit" name="submitModify" value="Update Coach">
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php require __DIR__ . "/partials/footer.php"; ?>
