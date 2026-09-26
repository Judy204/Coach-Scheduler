<?php
require_once __DIR__ . "/../controller/initSession.php";

if (isset($_GET['unassign']) && isset($_GET['coachID'])) {
    $cont->unassignCoachFromClass($_GET['unassign']);
    header("Location: classesByCoach.php?coachID=" . urlencode($_GET['coachID']));
    exit;
}

$coaches = $cont->getAllCoaches();
$selectedCoachID = $_POST['coachID'] ?? $_GET['coachID'] ?? null;
$selectedCoach = $selectedCoachID ? $cont->getCoachById($selectedCoachID) : null;
$assignedClasses = $selectedCoachID ? $cont->getClassesByCoach($selectedCoachID) : [];

$pageTitle = "Classes by Coach";
require __DIR__ . "/partials/header.php";
?>
    <div class="card">
        <h2>Display Classes by Coach</h2>

        <?php if (empty($coaches)): ?>
            <p>No coaches exist yet. <a class="action-link" href="addCoach.php">Add one first.</a></p>
        <?php else: ?>
            <form action="classesByCoach.php" method="post">
                <label for="coachID">Select Coach</label>
                <select id="coachID" name="coachID">
                    <?php foreach ($coaches as $coach): ?>
                        <option value="<?php echo htmlspecialchars($coach->coachID); ?>"
                            <?php echo ($selectedCoachID == $coach->coachID) ? "selected" : ""; ?>>
                            <?php echo htmlspecialchars($coach->coachName); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="submit" name="displayClasses" value="Display Classes">
            </form>
        <?php endif; ?>
    </div>

    <?php if ($selectedCoach): ?>
        <div class="card">
            <h2>Classes for <?php echo htmlspecialchars($selectedCoach->coachName); ?></h2>
            <?php if (empty($assignedClasses)): ?>
                <p>No classes assigned to this coach yet.</p>
            <?php else: ?>
                <table>
                    <tr><th>ID</th><th>Name</th><th>Day</th><th>Time</th><th></th></tr>
                    <?php foreach ($assignedClasses as $class): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($class->classID); ?></td>
                            <td><?php echo htmlspecialchars($class->className); ?></td>
                            <td><?php echo htmlspecialchars($class->classDay); ?></td>
                            <td><?php echo htmlspecialchars($class->classTime); ?></td>
                            <td>
                                <a class="action-link"
                                   href="classesByCoach.php?unassign=<?php echo urlencode($class->classID); ?>&coachID=<?php echo urlencode($selectedCoach->coachID); ?>"
                                   onclick="return confirm('Remove this class from the coach?');">
                                    Unassign
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>
