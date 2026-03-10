<?php
    include_once('../../dbconfig.php'); 
    $retVal = "Item update failed.";
    $status = 400;

    $fname = trim($_REQUEST['first_name_edit']);
    $lname = trim($_REQUEST['last_name_edit']);
    $password = trim($_REQUEST['password_edit']);
    $work_year = trim($_REQUEST['work_year_edit']);
    $allowed_leaves = trim($_REQUEST['allowed_leaves_edit']);
    $unannounced_leaves = trim($_REQUEST['unannounced_leaves_edit']);
    $position = trim($_REQUEST['position_edit']);
    $authority = trim($_REQUEST['authority_edit']);
    $employee_id = trim($_REQUEST['employee_id']);

    if ($password != "") {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $updateSQL = "UPDATE `employees` SET password = ? WHERE employee_id = ?";
        $stmt = $conn->prepare($updateSQL);
        $stmt->bind_param("ss",$password,$employee_id);
        $stmt->execute();
    }

    if ($authority == "Admin") {
        $deleteSQL = "DELETE `shift`, `absence_request` FROM `shift` INNER JOIN `absence_request` WHERE shift.employee_id = absence_request.employee_id AND shift.employee_id = ?";
        $stmt = $conn->prepare($deleteSQL);
        $stmt->bind_param("s",$employee_id);
        $stmt->execute();
    }

    $updateSQL = "UPDATE `employees` SET fname = ?, lname = ?, work_year = ?, allowed_leaves = ?, unannounced_leaves = ?, position = ?, authority = ? WHERE employee_id = ?";
    $stmt = $conn->prepare($updateSQL);
    $stmt->bind_param("ssssssss",$fname,$lname,$work_year,$allowed_leaves,$unannounced_leaves,$position,$authority,$employee_id);
    $stmt->execute();
    $stmt->close();
    $retVal = "Employee updated successfully.";
    $status = 200;



    $myObj = array(
        'status' => $status,
        'message' => $retVal  
    );

    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;
?>