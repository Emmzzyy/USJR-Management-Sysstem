<?php
require_once("data/db.php");
session_start();
session_regenerate_id();

$entryURL = $_SERVER['HTTP_REFERER'];

if($_POST && isset($_POST['clearEntries'])){
    $_SESSION['input']['deptID'] = null;
    $_SESSION['input']['deptFullName'] = null;
    $_SESSION['input']['deptShortName'] = null;
    $_SESSION['input']['deptCollID'] = null;
    $_SESSION['messages']['createSuccess'] = "";
    $_SESSION['messages']['createError'] = "";
    $_SESSION['errors']['deptID'] = "";
    $_SESSION['errors']['deptFullName'] = "";
    $_SESSION['errors']['deptShortName'] = "";
    $_SESSION['errors']['deptCollID'] = "";
    header("Location: $entryURL", true, 301);
}

if($_POST && isset($_POST['saveNewDepartmentEntry'])){
    $deptID = $_POST['deptID'];
    $deptFullName = $_POST['deptFullName'];
    $deptShortName = $_POST['deptShortName'];
    $deptCollID = $_POST['deptCollID'];

    $_SESSION['input']['deptID'] = $deptID;
    $_SESSION['input']['deptFullName'] = $deptFullName;
    $_SESSION['input']['deptShortName'] = $deptShortName;
    $_SESSION['input']['deptCollID'] = $deptCollID;

    if(!isset($_SESSION['errors']) || !is_array($_SESSION['errors'])) $_SESSION['errors'] = [];

    if(filter_var($deptID, FILTER_VALIDATE_INT) === false){
        $_SESSION['errors']['deptID'] = "Invalid ID entry or format";
    } elseif(empty(trim($deptID))) {
        $_SESSION['errors']['deptID'] = "Department ID is required";
    } else $_SESSION['errors']['deptID'] = "";

    if(filter_var($deptFullName, FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false){
        $_SESSION['errors']['deptFullName'] = "Invalid Full Name entry or format";
    } elseif(empty(trim($deptFullName))) {
        $_SESSION['errors']['deptFullName'] = "Department Full Name is required";
    } else $_SESSION['errors']['deptFullName'] = "";

    if(filter_var($deptShortName, FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false){
        $_SESSION['errors']['deptShortName'] = "Invalid Short Name entry or format";
    } elseif(empty(trim($deptShortName))) {
        $_SESSION['errors']['deptShortName'] = "Department Short Name is required";
    } else $_SESSION['errors']['deptShortName'] = "";

    if(filter_var($deptCollID, FILTER_VALIDATE_INT) === false){
        $_SESSION['errors']['deptCollID'] = "Invalid College ID";
    } elseif(empty(trim($deptCollID))) {
        $_SESSION['errors']['deptCollID'] = "College ID is required";
    } else {
        
        $chk = $db->prepare("SELECT collid FROM colleges WHERE collid = :collid");
        $chk->execute(['collid' => $deptCollID]);
        if(!$chk->fetch()) $_SESSION['errors']['deptCollID'] = "Selected College does not exist";
        else $_SESSION['errors']['deptCollID'] = "";
    }

    if(empty($_SESSION['errors']['deptID']) && empty($_SESSION['errors']['deptFullName']) && empty($_SESSION['errors']['deptShortName']) && empty($_SESSION['errors']['deptCollID'])){
        // Check if department ID already exists
        $checkIdStatement = $db->prepare("SELECT deptid FROM departments WHERE deptid = :deptid");
        $checkIdStatement->execute(['deptid' => $deptID]);
        
        // Check if department full name already exists
        $checkFullNameStatement = $db->prepare("SELECT deptfullname FROM departments WHERE deptfullname = :deptfullname");
        $checkFullNameStatement->execute(['deptfullname' => $deptFullName]);
        
        // Check if department short name already exists
        $checkShortNameStatement = $db->prepare("SELECT deptshortname FROM departments WHERE deptshortname = :deptshortname");
        $checkShortNameStatement->execute(['deptshortname' => $deptShortName]);
        
        if($checkIdStatement->rowCount() > 0){
            $_SESSION['messages']['createError'] = "Department ID already exists";
            $_SESSION['messages']['createSuccess'] = "";
        } elseif($checkFullNameStatement->rowCount() > 0){
            $_SESSION['messages']['createError'] = "Department already exists";
            $_SESSION['messages']['createSuccess'] = "";
        } elseif($checkShortNameStatement->rowCount() > 0){
            $_SESSION['messages']['createError'] = "Department short name already exists";
            $_SESSION['messages']['createSuccess'] = "";
        } else {
            $stmt = $db->prepare("INSERT INTO departments (deptid, deptfullname, deptshortname, deptcollid) VALUES (:deptid, :deptfullname, :deptshortname, :deptcollid)");
            $res = $stmt->execute(['deptid'=>$deptID,'deptfullname'=>$deptFullName,'deptshortname'=>$deptShortName,'deptcollid'=>$deptCollID]);
            if($res) {
                $_SESSION['messages']['createSuccess'] = "Department entry created successfully";
                $redirectColl = $deptCollID;
                header("Location: index.php?section=department&page=departmentList&deptcollid=" . urlencode($redirectColl), true, 302);
                exit;
            }
            else {
                $_SESSION['messages']['createError'] = "Failed to create department entry";
                header("Location: $entryURL", true, 301);
                exit;
            }
        }
    }
    
    // If there are validation errors, redirect back to form
    if(!empty($_SESSION['errors']['deptID']) || !empty($_SESSION['errors']['deptFullName']) || !empty($_SESSION['errors']['deptShortName']) || !empty($_SESSION['errors']['deptCollID'])){
        header("Location: $entryURL", true, 301);
        exit;
    }
    
    // Check if there are any error messages (from duplicate checks)
    if(!empty($_SESSION['messages']['createError'])){
        header("Location: $entryURL", true, 301);
        exit;
    }
}


if($_POST && isset($_POST['clearChanges'])){
    $_SESSION['input']['deptFullName'] = null;
    $_SESSION['input']['deptShortName'] = null;
    $_SESSION['input']['deptCollID'] = null;
    $_SESSION['messages']['updateSuccess'] = "";
    $_SESSION['messages']['updateError'] = "";
    $_SESSION['errors']['deptFullName'] = "";
    $_SESSION['errors']['deptShortName'] = "";
    $_SESSION['errors']['deptCollID'] = "";
    header("Location: $entryURL", true, 301);
}

if($_POST && isset($_POST['saveDepartmentChanges'])){
    $deptID = $_POST['deptID'] ?? null;
    $deptFullName = $_POST['deptFullName'] ?? '';
    $deptShortName = $_POST['deptShortName'] ?? '';
    $deptCollID = $_POST['deptCollID'] ?? $_POST['collid'] ?? null;

    
    $_SESSION['input']['deptFullName'] = $deptFullName;
    $_SESSION['input']['deptShortName'] = $deptShortName;
    $_SESSION['input']['deptCollID'] = $deptCollID;

    if(!isset($_SESSION['errors']) || !is_array($_SESSION['errors'])){
        $_SESSION['errors'] = [];
    }

    
    if(filter_var($deptFullName, FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false){
        $_SESSION['errors']['deptFullName'] = "Invalid Full Name entry or format";
    } else {
        $_SESSION['errors']['deptFullName'] = "";
    }

    
    if(filter_var($deptShortName, FILTER_VALIDATE_REGEXP, ["options"=>["regexp"=>"/^[A-z\s\-]+$/"]]) === false){
        $_SESSION['errors']['deptShortName'] = "Invalid Short Name entry or format";
    } else {
        $_SESSION['errors']['deptShortName'] = "";
    }

    
    if(filter_var($deptCollID, FILTER_VALIDATE_INT) === false){
        $_SESSION['errors']['deptCollID'] = "Invalid College ID";
    } else {
        $_SESSION['errors']['deptCollID'] = "";
    }

    if(empty($_SESSION['errors']['deptFullName']) && empty($_SESSION['errors']['deptShortName']) && empty($_SESSION['errors']['deptCollID'])){
        // Get current values from database
        $getCurrentStatement = $db->prepare("SELECT deptfullname, deptshortname, deptcollid FROM departments WHERE deptid = :deptid");
        $getCurrentStatement->execute(['deptid' => $deptID]);
        $currentData = $getCurrentStatement->fetch();
        
        // Check if values have actually changed
        if($currentData['deptfullname'] === $deptFullName && $currentData['deptshortname'] === $deptShortName && $currentData['deptcollid'] == $deptCollID){
            $_SESSION['messages']['updateError'] = "No changes made";
            $_SESSION['messages']['updateSuccess'] = "";
        } else {
            // Check for duplicates (excluding current record)
            $checkFullNameStatement = $db->prepare("SELECT deptfullname FROM departments WHERE deptfullname = :deptfullname AND deptid != :deptid");
            $checkFullNameStatement->execute(['deptfullname' => $deptFullName, 'deptid' => $deptID]);
            
            $checkShortNameStatement = $db->prepare("SELECT deptshortname FROM departments WHERE deptshortname = :deptshortname AND deptid != :deptid");
            $checkShortNameStatement->execute(['deptshortname' => $deptShortName, 'deptid' => $deptID]);
            
            if($checkFullNameStatement->rowCount() > 0){
                $_SESSION['messages']['updateError'] = "Department name already exists";
                $_SESSION['messages']['updateSuccess'] = "";
            } elseif($checkShortNameStatement->rowCount() > 0){
                $_SESSION['messages']['updateError'] = "Department short name already exists";
                $_SESSION['messages']['updateSuccess'] = "";
            } else {
                $stmt = $db->prepare("UPDATE departments SET deptfullname = :deptfullname, deptshortname = :deptshortname WHERE deptid = :deptid");
                $res = $stmt->execute(['deptfullname'=>$deptFullName,'deptshortname'=>$deptShortName,'deptid'=>$deptID]);
                if($res){
                    $_SESSION['messages']['updateSuccess'] = "Department entry updated successfully";
                    $_SESSION['input'] = [];
                    $_SESSION['errors'] = [];
                } else {
                    $_SESSION['messages']['updateError'] = "Failed to update department entry";
                }
            }
        }
    }
    header("Location: $entryURL", true, 301);
}

if($_POST && isset($_POST['confirmDeleteDepartment'])){
    $deptid = $_POST['deptid'];
    // get the college id for redirect after deletion
    $getColl = $db->prepare("SELECT deptcollid FROM departments WHERE deptid = :deptid");
    $getColl->execute(['deptid' => $deptid]);
    $collRow = $getColl->fetch();
    $redirectColl = $collRow['deptcollid'] ?? null;
    
    $delStudents = $db->prepare("DELETE s FROM students s JOIN programs p ON s.studprogid = p.progid WHERE p.progcolldeptid = :deptid");
    $delStudents->execute(['deptid' => $deptid]);
    
    $delPrograms = $db->prepare("DELETE FROM programs WHERE progcolldeptid = :deptid");
    $delPrograms->execute(['deptid' => $deptid]);
    
    $delDept = $db->prepare("DELETE FROM departments WHERE deptid = :deptid");
    $res = $delDept->execute(['deptid' => $deptid]);
    if($res) $_SESSION['messages']['updateSuccess'] = "Department deleted";
    else $_SESSION['messages']['updateError'] = "Failed to delete department";
    if(!empty($redirectColl)){
        header("Location: index.php?section=department&page=departmentList&deptcollid=" . urlencode($redirectColl), true, 302);
        exit;
    }
    header("Location: $entryURL", true, 301);
}
