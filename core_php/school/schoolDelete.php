<?php
    require_once("data/db.php");
    session_start();
    session_regenerate_id();

    $schoolID = $_GET['collid'];

    $dbStatement = $db->prepare("SELECT * FROM colleges WHERE collid = :schoolID");
    $dbStatement->execute(['schoolID' => $schoolID]);
    $school = $dbStatement->fetch();

    if(!$school) {
        header("Location: index.php?section=school&page=schoolList", true, 301);
        exit;
    }
?>
<h1>School Delete</h1>
<span>
    <?php echo $_SESSION['messages']['deleteSuccess'] ?? null; ?>
    <?php echo $_SESSION['messages']['deleteError'] ?? null; ?>
</span>

<?php if(!isset($_GET['confirm'])): ?>
<div class="confirmation-message">
    <h3>Are you sure you want to delete this school?</h3>
    <p><strong><?php echo htmlspecialchars($school['collfullname']); ?></strong> (<?php echo htmlspecialchars($school['collshortname']); ?>)</p>
    <p style="color: red;">This action cannot be undone and will also delete all associated departments, programs, and students.</p>
</div>
<form action="index.php?section=school&page=schoolDelete&collid=<?php echo $school['collid']; ?>&confirm=1" method="post">
    <input type="hidden" name="schoolID" value="<?php echo $school['collid']; ?>">
    <table>
        <tr>
            <td style="width: 10em;">School ID:</td>
            <td style="width: 30em;"><input type="text" id="schoolID" name="schoolID" value="<?php echo $school['collid']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>School Full Name:</td>
            <td><input type="text" id="schoolFullName" name="schoolFullName" value="<?php echo $school['collfullname']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>School Short Name:</td>
            <td><input type="text" id="schoolShortName" name="schoolShortName" value="<?php echo $school['collshortname']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td colspan="2">
                <a href="index.php?section=school&page=schoolList" class="btn btn-primary">
                    Cancel
                </a>                
                <button type="submit" name="confirmDelete" class="btn btn-danger">
                    Yes, Delete School
                </button>
            </td>
        </tr>
    </table>
</form>
<?php else: ?>
<div class="confirmation-message">
    <h3>Final Confirmation</h3>
    <p style="color: red; font-weight: bold;">This is your final chance to cancel. All data will be permanently deleted!</p>
</div>
<form action="index.php?section=school&page=processDataChanges" method="post">
    <table>
        <tr>
            <td style="width: 10em;">School ID:</td>
            <td style="width: 30em;"><input type="text" id="schoolID" name="schoolID" value="<?php echo $school['collid']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>School Full Name:</td>
            <td><input type="text" id="schoolFullName" name="schoolFullName" value="<?php echo $school['collfullname']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td>School Short Name:</td>
            <td><input type="text" id="schoolShortName" name="schoolShortName" value="<?php echo $school['collshortname']; ?>" readonly class="data-input"></td>
        </tr>
        <tr>
            <td colspan="2">
                <a href="index.php?section=school&page=schoolList" class="btn btn-primary">
                    Cancel Operation
                </a>                
                <button type="submit" name="confirmDelete" class="btn btn-danger">
                    Confirm Delete
                </button>
            </td>
        </tr>
    </table>
</form>
<?php endif; ?>    
