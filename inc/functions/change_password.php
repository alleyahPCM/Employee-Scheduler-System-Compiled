<?php
    include_once('../../dbconfig.php'); 
    $retVal = "Password change failed.";
    $status = 400;

    $password = trim($_REQUEST['password']);
    $confirm_password = trim($_REQUEST['confirm_password']);
    $employee_id = trim($_REQUEST['employee_id']);

    if ($password != "") {
        if ($password == $confirm_password) {
            $password = password_hash($password, PASSWORD_DEFAULT);
            $updateSQL = "UPDATE `employees` SET password = ? WHERE employee_id = ?";
            $stmt = $conn->prepare($updateSQL);
            $stmt->bind_param("ss",$password,$employee_id);
            $stmt->execute();
            $stmt->close();
            $retVal = "Password updated successfully.";
            $status = 200;
        } else {
            $retVal = "Passwords do not match!";
        }
    }

    $myObj = array(
        'status' => $status,
        'message' => $retVal  
    );

    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;
?>