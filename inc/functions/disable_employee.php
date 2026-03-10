<?php
    include_once('../../dbconfig.php'); 
    $retVal = "Disable failed.";
    $status = 400;

    $employee_id = trim($_REQUEST['employee_id']);

    $updateSQL = "UPDATE `employees` SET authority = 'Disabled' WHERE employee_id = ?";
    $stmt = $conn->prepare($updateSQL);
    $stmt->bind_param("s",$employee_id);
    $stmt->execute();
    $stmt->close();
    $retVal = "Employee disabled successfully.";
    $status = 200;

    $myObj = array(
        'status' => $status,
        'message' => $retVal
    );

    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;
?>