<?php
require_once("data/db.php");
session_start();
session_regenerate_id();

$deptid = $_GET['deptid'] ?? null;
$stmt = $db->prepare("SELECT * FROM departments WHERE deptid = :deptid");
$stmt->execute(['deptid' => $deptid]);
$dept = $stmt->fetch();

if(!$dept) {
    header("Location: index.php?section=department&page=departmentList", true, 301);
    exit;
}


$collStmt = $db->prepare("SELECT * FROM colleges WHERE collid = :collid");
$collStmt->execute(['collid' => $dept['deptcollid']]);
$coll = $collStmt->fetch();


$progStmt = $db->prepare("SELECT progid, progfullname FROM programs WHERE progcolldeptid = :deptid");
$progStmt->execute(['deptid' => $deptid]);
$progs = $progStmt->fetchAll();
?>
<h1>Department Delete</h1>
<span>
    <?php echo $_SESSION['messages']['deleteSuccess'] ?? null; ?>
    <?php echo $_SESSION['messages']['deleteError'] ?? null; ?>
</span>

<?php if(!isset($_GET['confirm'])): ?>
<div class="confirmation-message">
    <h3>Are you sure you want to delete this department?</h3>
    <p><strong><?php echo htmlspecialchars($dept['deptfullname']); ?></strong> (<?php echo htmlspecialchars($dept['deptshortname']); ?>)</p>
    <p style="color: red;">This action cannot be undone and will also delete all associated programs and students.</p>
</div>

<h3>College</h3>
<table style="border: 2px solid #ccc; border-collapse: collapse; width: 100%;">
    <tr style="border: 2px solid #ccc;"><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">College ID</th><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">College Name</th></tr>
    <tr style="border: 2px solid #ccc;">
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($coll['collid']); ?></td>
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($coll['collfullname']); ?></td>
    </tr>
</table>

<h3>Department to Delete</h3>
<table style="border: 2px solid #ccc; border-collapse: collapse; width: 100%;">
    <tr style="border: 2px solid #ccc;"><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Department ID</th><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Full Name</th><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Short Name</th></tr>
    <tr style="border: 2px solid #ccc;">
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($dept['deptid']); ?></td>
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($dept['deptfullname']); ?></td>
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($dept['deptshortname']); ?></td>
    </tr>
</table>
<?php if(count($progs)): ?>
    <h3>Programs That Will Be Deleted</h3>
    <table style="border: 2px solid #ccc; border-collapse: collapse; width: 100%;">
        <tr style="border: 2px solid #ccc;"><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Program ID</th><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Program Name</th></tr>
        <?php foreach($progs as $p): ?>
            <tr style="border: 2px solid #ccc;">
                <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($p['progid']); ?></td>
                <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($p['progfullname']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p><em>No programs under this department.</em></p>
<?php endif; ?>

<form action="index.php?section=department&page=departmentDelete&deptid=<?php echo $dept['deptid']; ?>&confirm=1" method="post">
    <input type="hidden" name="deptid" value="<?php echo $dept['deptid']; ?>">
    <table>
        <tr>
            <td style="width: 10em;">Department ID:</td>
            <td style="width: 30em;"><input type="text" id="deptid" name="deptid" value="<?php echo $dept['deptid']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>Department Full Name:</td>
            <td><input type="text" id="deptFullName" name="deptFullName" value="<?php echo $dept['deptfullname']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>Department Short Name:</td>
            <td><input type="text" id="deptShortName" name="deptShortName" value="<?php echo $dept['deptshortname']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>College ID:</td>
            <td><input type="text" id="deptCollID" name="deptCollID" value="<?php echo $dept['deptcollid']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td colspan="2">
                <a href="index.php?section=department&page=departmentList&deptcollid=<?php echo $dept['deptcollid']; ?>" class="btn btn-primary">Cancel</a>
                <button type="submit" name="confirmDeleteDepartment" class="btn btn-danger">Yes, Delete Department</button>
            </td>
        </tr>
    </table>
</form>
<?php else: ?>
<div class="confirmation-message">
    <h3>Final Confirmation</h3>
    <p style="color: red; font-weight: bold;">This is your final chance to cancel. All data will be permanently deleted!</p>
</div>

<h3>College</h3>
<table style="border: 2px solid #ccc; border-collapse: collapse; width: 100%;">
    <tr style="border: 2px solid #ccc;"><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">College ID</th><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">College Name</th></tr>
    <tr style="border: 2px solid #ccc;">
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($coll['collid']); ?></td>
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($coll['collfullname']); ?></td>
    </tr>
</table>

<h3>Department to Delete</h3>
<table style="border: 2px solid #ccc; border-collapse: collapse; width: 100%;">
    <tr style="border: 2px solid #ccc;"><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Department ID</th><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Full Name</th><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Short Name</th></tr>
    <tr style="border: 2px solid #ccc;">
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($dept['deptid']); ?></td>
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($dept['deptfullname']); ?></td>
        <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($dept['deptshortname']); ?></td>
    </tr>
</table>
<?php if(count($progs)): ?>
    <h3>Programs That Will Be Deleted</h3>
    <table style="border: 2px solid #ccc; border-collapse: collapse; width: 100%;">
        <tr style="border: 2px solid #ccc;"><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Program ID</th><th style="border: 2px solid #ccc; padding: 8px; background-color: #f5f5f5;">Program Name</th></tr>
        <?php foreach($progs as $p): ?>
            <tr style="border: 2px solid #ccc;">
                <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($p['progid']); ?></td>
                <td style="border: 2px solid #ccc; padding: 8px;"><?php echo htmlspecialchars($p['progfullname']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p><em>No programs under this department.</em></p>
<?php endif; ?>

<form action="index.php?section=department&page=processDepartmentData" method="post">
    <input type="hidden" name="deptid" value="<?php echo $dept['deptid']; ?>">
    <table>
        <tr>
            <td style="width: 10em;">Department ID:</td>
            <td style="width: 30em;"><input type="text" id="deptid" name="deptid" value="<?php echo $dept['deptid']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>Department Full Name:</td>
            <td><input type="text" id="deptFullName" name="deptFullName" value="<?php echo $dept['deptfullname']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>Department Short Name:</td>
            <td><input type="text" id="deptShortName" name="deptShortName" value="<?php echo $dept['deptshortname']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>College ID:</td>
            <td><input type="text" id="deptCollID" name="deptCollID" value="<?php echo $dept['deptcollid']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td colspan="2">
                <a href="index.php?section=department&page=departmentList&deptcollid=<?php echo $dept['deptcollid']; ?>" class="btn btn-primary">Cancel Operation</a>
                <button type="submit" name="confirmDeleteDepartment" class="btn btn-danger">Confirm Delete</button>
            </td>
        </tr>
    </table>
</form>
<?php endif; ?>
