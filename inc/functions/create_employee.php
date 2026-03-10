<?php
    include_once('../../dbconfig.php');
    $retVal = "";
    $isValid = false;
    $status = 400;
    $data = 0;


    $fname = trim($_REQUEST['first_name']);
    $lname = trim($_REQUEST['last_name']);
    $password = trim($_REQUEST['password']);
    $work_year = trim($_REQUEST['work_year']);
    $allowed_leaves = trim($_REQUEST['allowed_leaves']);
    $unannounced_leaves = trim($_REQUEST['unannounced_leaves']);
    $position = trim($_REQUEST['position']);
    $authority = trim($_REQUEST['authority']);

 
    $id = rand(100000,999999);
    while($isValid == false){ 
        $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows == 0){
            $isValid = true;
        } else {
            $id = rand(100000,999999);
        }
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    $insertSQL = "INSERT INTO employees(employee_id,fname,lname,password,work_year,allowed_leaves,unannounced_leaves,position,authority) values(?,?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($insertSQL);
    $stmt->bind_param("sssssssss",$id,$fname,$lname,$password,$work_year,$allowed_leaves,$unannounced_leaves,$position,$authority);
    $stmt->execute();
    $stmt->close();
    $retVal = "Employee created successfully.";
    $status = 200;
 

    $myObj = array(
        'status' => $status,
        'data' => $data,
        'message' => $retVal  
    );
    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;

    $conn->close();
?>