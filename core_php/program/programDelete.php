<?php
require_once("data/db.php");
session_start();
session_regenerate_id();

$progid = $_GET['progid'] ?? null;
$stmt = $db->prepare("SELECT * FROM programs WHERE progid = :progid");
$stmt->execute(['progid' => $progid]);
$prog = $stmt->fetch();

if(!$prog) {
    header("Location: index.php?section=program&page=programList", true, 301);
    exit;
}


$collStmt = $db->prepare("SELECT * FROM colleges WHERE collid = :collid");
$collStmt->execute(['collid' => $prog['progcollid']]);
$coll = $collStmt->fetch();


$deptStmt = $db->prepare("SELECT * FROM departments WHERE deptid = :deptid");
$deptStmt->execute(['deptid' => $prog['progcolldeptid']]);
$dept = $deptStmt->fetch();


?>
<h1>Program Delete</h1>
<span id="pageMessages">
    <?php echo $_SESSION['messages']['deleteSuccess'] ?? ''; ?>
    <?php echo $_SESSION['messages']['deleteError'] ?? ''; ?>
</span>

<?php if(!isset($_GET['confirm'])): ?>
<div class="confirmation-message">
    <h3>Are you sure you want to delete this program?</h3>
    <p><strong><?php echo htmlspecialchars($prog['progfullname']); ?></strong> (<?php echo htmlspecialchars($prog['progshortname']); ?>)</p>
    <p style="color: red;">This action cannot be undone and will also delete all related students.</p>
</div>

<h3>College Information</h3>
<table>
    <tr><th>College ID</th><th>College Name</th></tr>
    <tr>
        <td><?php echo htmlspecialchars($coll['collid']); ?></td>
        <td><?php echo htmlspecialchars($coll['collfullname']); ?></td>
    </tr>
</table>

<h3>Department Information</h3>
<table>
    <tr><th>Department ID</th><th>Department Name</th></tr>
    <tr>
        <td><?php echo htmlspecialchars($dept['deptid']); ?></td>
        <td><?php echo htmlspecialchars($dept['deptfullname']); ?></td>
    </tr>
</table>

<form action="index.php?section=program&page=programDelete&progid=<?php echo $prog['progid']; ?>&confirm=1" method="post">
    <label for="progid">Program ID</label>
    <input type="text" id="progid" name="progid" value="<?php echo htmlspecialchars($prog['progid']); ?>" readonly>

    <label for="progfullname">Full Name</label>
    <input type="text" id="progfullname" name="progfullname" value="<?php echo htmlspecialchars($prog['progfullname']); ?>" readonly>

    <label for="progshortname">Short Name</label>
    <input type="text" id="progshortname" name="progshortname" value="<?php echo htmlspecialchars($prog['progshortname']); ?>" readonly>

    <input type="hidden" name="progcollid" value="<?php echo htmlspecialchars($prog['progcollid']); ?>">
    <input type="hidden" name="deptid" value="<?php echo htmlspecialchars($prog['progcolldeptid']); ?>">

    <a href="index.php?section=program&page=programListByDept&progcollid=<?php echo htmlspecialchars($prog['progcollid']); ?>&deptid=<?php echo htmlspecialchars($prog['progcolldeptid']); ?>" class="btn btn-primary">Cancel</a>
    <button type="submit" name="confirmDeleteProgram" class="btn btn-danger">Yes, Delete Program</button>
</form>
<?php else: ?>
<div class="confirmation-message">
    <h3>Final Confirmation</h3>
    <p style="color: red; font-weight: bold;">This is your final chance to cancel. All program data and related students will be permanently deleted!</p>
</div>

<h3>College Information</h3>
<table>
    <tr><th>College ID</th><th>College Name</th></tr>
    <tr>
        <td><?php echo htmlspecialchars($coll['collid']); ?></td>
        <td><?php echo htmlspecialchars($coll['collfullname']); ?></td>
    </tr>
</table>

<h3>Department Information</h3>
<table>
    <tr><th>Department ID</th><th>Department Name</th></tr>
    <tr>
        <td><?php echo htmlspecialchars($dept['deptid']); ?></td>
        <td><?php echo htmlspecialchars($dept['deptfullname']); ?></td>
    </tr>
</table>

<form action="index.php?section=program&page=processProgramData" method="post">
    <label for="progid">Program ID</label>
    <input type="text" id="progid" name="progid" value="<?php echo htmlspecialchars($prog['progid']); ?>" readonly>

    <label for="progfullname">Full Name</label>
    <input type="text" id="progfullname" name="progfullname" value="<?php echo htmlspecialchars($prog['progfullname']); ?>" readonly>

    <label for="progshortname">Short Name</label>
    <input type="text" id="progshortname" name="progshortname" value="<?php echo htmlspecialchars($prog['progshortname']); ?>" readonly>

    <input type="hidden" name="progcollid" value="<?php echo htmlspecialchars($prog['progcollid']); ?>">
    <input type="hidden" name="deptid" value="<?php echo htmlspecialchars($prog['progcolldeptid']); ?>">

    <a href="index.php?section=program&page=programListByDept&progcollid=<?php echo htmlspecialchars($prog['progcollid']); ?>&deptid=<?php echo htmlspecialchars($prog['progcolldeptid']); ?>" class="btn btn-primary">Cancel Operation</a>
    <button type="submit" name="confirmDeleteProgram" class="btn btn-danger">Confirm Delete</button>
</form>
<?php endif; ?>
