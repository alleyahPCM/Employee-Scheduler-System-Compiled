<?php
    include_once('../../dbconfig.php'); 
    $retVal = "Employee update failed.";
    $status = 400;

    $fname = trim($_REQUEST['first_name_edit']);
    $mname = trim($_REQUEST['middle_name_edit']);
    $lname = trim($_REQUEST['last_name_edit']);
    $email = trim($_REQUEST['email_edit']);
    $work_year = trim($_REQUEST['work_year_edit']);
    $allowed_leaves = trim($_REQUEST['allowed_leaves_edit']);
    $position = trim($_REQUEST['position_edit']);
    $department = trim($_REQUEST['department_edit']);
    $authority = trim($_REQUEST['authority_edit']);
    $employee_id = trim($_REQUEST['employee_id']);


    if ($authority == "Admin") {
        $deleteSQL = "DELETE `shift`, `absence_request` FROM `shift` INNER JOIN `absence_request` WHERE shift.employee_id = absence_request.employee_id AND shift.employee_id = ?";
        $stmt = $conn->prepare($deleteSQL);
        $stmt->bind_param("s",$employee_id);
        $stmt->execute();
    }

    $stmt = $conn->prepare("SELECT * FROM employees WHERE email = ? AND employee_id != ?");
    $stmt->bind_param("ss", $email,$employee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $obj = mysqli_fetch_object($result); 
    $stmt->close();
    if($result->num_rows == 0){
        $updateSQL = "UPDATE `employees` SET fname = ?, mname = ?, lname = ?, email = ?, work_year = ?, allowed_leaves = ?, position = ?, department = ?, authority = ? WHERE employee_id = ?";
        $stmt = $conn->prepare($updateSQL);
        $stmt->bind_param("ssssssssss",$fname,$mname,$lname,$email,$work_year,$allowed_leaves,$position,$department,$authority,$employee_id);
        $stmt->execute();
        $stmt->close();
        $retVal = "Employee updated successfully.";
        $status = 200;
    } else {
        $retVal = "Email already in use!";
    }



    $myObj = array(
        'status' => $status,
        'message' => $retVal  
    );

    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;
?>