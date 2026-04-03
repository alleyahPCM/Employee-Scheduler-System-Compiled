<?php 
	session_start();
	require_once('../../dbconfig.php'); 
    $retVal = "";
    $isValid = true;
    $status = 400;
    $data = []; 

    $employee_id = trim($_REQUEST['employee_id']);
    $password = trim($_REQUEST['password']);

    // Check fields are empty or not
    if($employee_id == '' || $password == ''){
        $isValid = false;
        $retVal = "Please fill all fields.";
    }

    // Check if email already exists
    if($isValid){
        $stmt = $conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
        $stmt->bind_param("s", $employee_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $obj = mysqli_fetch_object($result); 
        $stmt->close();
        if($result->num_rows > 0){
            $isPassword = password_verify ($password , $obj->password);
            if($isPassword == true){
                $status = 200;
                //$retVal = "Success.";
                $data = $obj;
                //we get all data from session
                $_SESSION['employee_id'] = $obj->employee_id;
                $_SESSION['user_fname'] = $obj->fname;
                $_SESSION['user_mname'] = substr($obj->mname,0,1);
                $_SESSION['user_lname'] = $obj->lname;
				$_SESSION['auth'] = $obj->authority;
				$_SESSION['timestamp'] = time();
            }else{
                $retVal = "You may have entered a wrong email or password.";
            }
        }else{
            $retVal = "Account does not exist.";
        }
    }

    $myObj = array(
        'status' => $status,
        'data' => "",
        'message' => $retVal  
    );
    $myJSON = json_encode($myObj, JSON_FORCE_OBJECT);
    echo $myJSON;

    $conn->close();
?>