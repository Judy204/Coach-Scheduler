<?php
require_once __DIR__ . "/../controller/initSession.php";

$classes = $cont->getAllClasses();
$coachNameCache = [];
foreach ($cont->getAllCoaches() as $c) {
    $coachNameCache[$c->coachID] = $c->coachName;
}

$perPage = 3;
$totalClasses = count($classes);
$totalPages = max(1, (int)ceil($totalClasses / $perPage));
$currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$currentPage = min($currentPage, $totalPages);
$startIndex = ($currentPage - 1) * $perPage;
$pageClasses = array_slice($classes, $startIndex, $perPage);

$pageTitle = "All Classes";
require __DIR__ . "/partials/header.php";
?>
    <div class="card">
        <h2>All Classes</h2>

        <?php if (empty($classes)): ?>
            <p>No classes found. <a class="action-link" href="addClass.php">Add the first one.</a></p>
        <?php else: ?>
            <table>
                <tr><th>ID</th><th>Name</th><th>Day</th><th>Time</th><th>Coach</th></tr>
                <?php foreach ($pageClasses as $class): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($class->classID); ?></td>
                        <td><?php echo htmlspecialchars($class->className); ?></td>
                        <td><?php echo htmlspecialchars($class->classDay); ?></td>
                        <td><?php echo htmlspecialchars($class->classTime); ?></td>
                        <td>
                            <?php if ($class->hasCoach() && isset($coachNameCache[$class->coachID])): ?>
                                <span class="badge assigned"><?php echo htmlspecialchars($coachNameCache[$class->coachID]); ?></span>
                            <?php else: ?>
                                <span class="badge unassigned">Unassigned</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <div class="pagination">
                <?php if ($currentPage > 1): ?>
                    <a href="allClasses.php?page=<?php echo $currentPage - 1; ?>">&laquo; Previous</a>
                <?php endif; ?>
                Page <?php echo $currentPage; ?> of <?php echo $totalPages; ?>
                <?php if ($currentPage < $totalPages): ?>
                    <a href="allClasses.php?page=<?php echo $currentPage + 1; ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
<?php require __DIR__ . "/partials/footer.php"; ?>
