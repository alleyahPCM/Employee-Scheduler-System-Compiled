<?php
    include_once('../../dbconfig.php');
    $retVal = "";
    $isValid = false;
    $status = 400;
    $data = 0;


    $fname = trim($_REQUEST['first_name']);
    $mname = trim($_REQUEST['middle_name']);
    $lname = trim($_REQUEST['last_name']);
    $email = trim($_REQUEST['email']);
    $password = trim($_REQUEST['password']);
    $work_year = trim($_REQUEST['work_year']);
    $allowed_leaves = trim($_REQUEST['allowed_leaves']);
    $position = trim($_REQUEST['position']);
    $department = trim($_REQUEST['department']);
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

    $stmt = $conn->prepare("SELECT * FROM employees WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $obj = mysqli_fetch_object($result); 
    $stmt->close();
    if($result->num_rows == 0){
        $password = password_hash($password, PASSWORD_DEFAULT);

        $insertSQL = "INSERT INTO employees(employee_id,fname,mname,lname,email,password,work_year,allowed_leaves,position,department,authority) values(?,?,?,?,?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($insertSQL);
        $stmt->bind_param("sssssssssss",$id,$fname,$mname,$lname,$email,$password,$work_year,$allowed_leaves,$position,$department,$authority);
        $stmt->execute();
        $stmt->close();
        $retVal = "Employee created successfully.";
        $status = 200;
    } else {
        $retVal = "Email already in use!";
    }

 

    $myObj = array(
        'status' => $status,
        'data' => $data,
        'message' => $retVal  
    );
    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;

    $conn->close();
?>